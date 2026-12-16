<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use App\Models\VoucherItem;
use App\Models\VoucherImage;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use ArPHP\I18N\Arabic;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class VoucherController extends Controller
{
    private function requireAuth()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        return null;
    }

    public function index()
    {
        if ($redirect = $this->requireAuth()) return $redirect;

        $nextNumber = (Voucher::max('voucher_number') ?? 11000) + 1;

        // All users see all registered customer names (better UX for repeat clients)
        $customerNames = Voucher::distinct()->orderBy('customer_name')->pluck('customer_name');

        return view('voucher.form', compact('nextNumber', 'customerNames'));
    }

    public function history()
    {
        if ($redirect = $this->requireAuth()) return $redirect;

        $vouchers = Auth::user()
            ->vouchers()
            ->withCount('images')
            ->orderBy('voucher_number', 'desc')
            ->get();

        $customerNames = Voucher::distinct()
            ->orderBy('customer_name')
            ->pluck('customer_name');

        return view('voucher.history', compact('vouchers', 'customerNames'));
    }

    public function show(Voucher $voucher)
    {
        if ($redirect = $this->requireAuth()) return $redirect;

        if (!Auth::user()->isAdmin() && $voucher->user_id !== Auth::id()) {
            abort(403);
        }

        $voucher->load('items', 'images');

        $voucherTypes = [
            'visit'      => t('سند صيانة'),
            'delivery'   => t('سند تسليم'),
            'receive'    => t('سند استلام'),
            'inspection' => t('كشف موقع'),
        ];

        return view('voucher.show', compact('voucher', 'voucherTypes'));
    }

    public function generate(Request $request)
    {
        if ($redirect = $this->requireAuth()) return $redirect;

        $request->validate([
            'customer_name'       => 'required|string|max:255',
            'voucher_type'        => 'required|in:visit,delivery,receive,inspection',
            'description'         => 'nullable|string',
            'recipient_name'      => 'nullable|string|max:255',
            'our_name'            => 'nullable|string|max:255',
            'items'               => 'nullable|array',
            'items.*.item'        => 'nullable|string|max:255',
            'items.*.qty'         => 'nullable|string|max:50',
            'items.*.description' => 'nullable|string|max:500',
            'images'              => 'nullable|array',
            'images.*'            => 'nullable|image|max:10240',
        ]);

        $voucherNumber = (Voucher::max('voucher_number') ?? 11000) + 1;

        $voucherTypes = [
            'visit'      => 'سند صيانة',
            'delivery'   => 'سند تسليم',
            'receive'    => 'سند استلام',
            'inspection' => 'كشف موقع',
        ];

        // Save voucher to DB
        $voucher = Voucher::create([
            'user_id'        => Auth::id(),
            'voucher_number' => $voucherNumber,
            'customer_name'  => $request->customer_name,
            'voucher_type'   => $request->voucher_type,
            'description'    => $request->description,
            'recipient_name' => $request->recipient_name,
            'our_name'       => $request->our_name,
            'date'           => $request->input('date', now()->format('Y-m-d')),
        ]);

        // Save items
        $items = $request->input('items', []);
        foreach ($items as $item) {
            if (!empty($item['item']) || !empty($item['qty']) || !empty($item['description'])) {
                VoucherItem::create([
                    'voucher_id'  => $voucher->id,
                    'item'        => $item['item'] ?? null,
                    'qty'         => $item['qty'] ?? null,
                    'description' => $item['description'] ?? null,
                ]);
            }
        }

        // Save uploaded images (NOT included in PDF)
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $imageFile) {
                if ($imageFile && $imageFile->isValid()) {
                    $filename = uniqid() . '_' . $imageFile->getClientOriginalName();
                    // Store directly in public/uploads/voucher-images/{id}/
                    $destinationPath = public_path('uploads/voucher-images/' . $voucher->id);
                    $imageFile->move($destinationPath, $filename);
                    
                    VoucherImage::create([
                        'voucher_id'    => $voucher->id,
                        'path'          => 'uploads/voucher-images/' . $voucher->id . '/' . $filename,
                        'original_name' => $imageFile->getClientOriginalName(),
                    ]);
                }
            }
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'download_url' => route('voucher.reprint', $voucher),
                'redirect_url' => route('voucher.history'),
            ]);
        }

        return $this->renderPdf($voucher);
    }

    public function reprint(Voucher $voucher)
    {
        if ($redirect = $this->requireAuth()) return $redirect;

        if (!Auth::user()->isAdmin() && $voucher->user_id !== Auth::id()) {
            abort(403);
        }

        return $this->renderPdf($voucher);
    }

    private function renderPdf(Voucher $voucher)
    {
        $voucherTypes = [
            'visit'      => 'سند صيانة',
            'delivery'   => 'سند تسليم',
            'receive'    => 'سند استلام',
            'inspection' => 'كشف موقع',
        ];

        $arabic = new Arabic();

        $logoPath = public_path('logo.png');
        $logo = null;
        if (file_exists($logoPath)) {
            $logoData = base64_encode(file_get_contents($logoPath));
            $logo = 'data:image/png;base64,' . $logoData;
        }

        $itemsArray = $voucher->items->map(fn($i) => [
            'item'        => $i->item,
            'qty'         => $i->qty,
            'description' => $i->description,
        ])->toArray();

        // Convert attached voucher images to base64 for embedding in the PDF
        $encodedImages = [];
        $voucher->load('images');
        foreach ($voucher->images as $img) {
            $path = public_path($img->path);
            if (file_exists($path)) {
                $ext = pathinfo($path, PATHINFO_EXTENSION);
                $imgData = base64_encode(file_get_contents($path));
                $encodedImages[] = 'data:image/' . $ext . ';base64,' . $imgData;
            }
        }

        $data = [
            'customer_name'  => $voucher->customer_name,
            'voucher_type'   => $voucher->voucher_type,
            'voucher_label'  => $voucherTypes[$voucher->voucher_type] ?? 'سند',
            'description'    => $voucher->description,
            'voucher_number' => $voucher->voucher_number,
            'date'           => $voucher->date ? $voucher->date->format('Y-m-d') : now()->format('Y-m-d'),
            'recipient_name' => $voucher->recipient_name,
            'our_name'       => $voucher->our_name,
            'items'          => $itemsArray,
            'images'         => $encodedImages,
            'arabic'         => $arabic,
            'logo'           => $logo,
            'font_regular'   => str_replace('\\', '/', storage_path('fonts/cairo-v31-arabic-regular.ttf')),
            'font_bold'      => str_replace('\\', '/', storage_path('fonts/cairo-v31-arabic-700.ttf')),
        ];

        $pdf = Pdf::loadView('voucher.pdf', $data)
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled'      => true,
                'defaultFont'          => 'DejaVu Sans',
                'enable_php'           => true,
                'dpi'                  => 150,
                'chroot'               => base_path(),
            ]);

        $filename = 'voucher-' . $voucher->voucher_number . '-' . now()->format('Ymd') . '.pdf';
        
        $pdfOutput = $pdf->output();
        
        return response($pdfOutput, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Length' => strlen($pdfOutput),
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    public function edit(Voucher $voucher)
    {
        if ($redirect = $this->requireAuth()) return $redirect;

        // Verify ownership or admin access
        if (!Auth::user()->isAdmin() && $voucher->user_id !== Auth::id()) {
            abort(403);
        }

        $voucher->load('items', 'images');
        $customerNames = Voucher::distinct()->orderBy('customer_name')->pluck('customer_name');
        return view('voucher.form', compact('voucher', 'customerNames'));
    }

    public function update(Request $request, Voucher $voucher)
    {
        if ($redirect = $this->requireAuth()) return $redirect;

        // Verify ownership or admin access
        if (!Auth::user()->isAdmin() && $voucher->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'customer_name'       => 'required|string|max:255',
            'voucher_type'        => 'required|in:visit,delivery,receive,inspection',
            'description'         => 'nullable|string',
            'recipient_name'      => 'nullable|string|max:255',
            'our_name'            => 'nullable|string|max:255',
            'items'               => 'nullable|array',
            'items.*.item'        => 'nullable|string|max:255',
            'items.*.qty'         => 'nullable|string|max:50',
            'items.*.description' => 'nullable|string|max:500',
            'images'              => 'nullable|array',
            'images.*'            => 'nullable|image|max:10240',
            'delete_images'       => 'nullable|array',
            'delete_images.*'     => 'integer|exists:voucher_images,id',
        ]);

        // Update basic info
        $voucher->update([
            'customer_name'  => $request->customer_name,
            'voucher_type'   => $request->voucher_type,
            'description'    => $request->description,
            'recipient_name' => $request->recipient_name,
            'our_name'       => $request->our_name,
            'date'           => $request->input('date', $voucher->date ? $voucher->date->format('Y-m-d') : now()->format('Y-m-d')),
        ]);

        // Rebuild items
        $voucher->items()->delete();
        $items = $request->input('items', []);
        foreach ($items as $item) {
            if (!empty($item['item']) || !empty($item['qty']) || !empty($item['description'])) {
                VoucherItem::create([
                    'voucher_id'  => $voucher->id,
                    'item'        => $item['item'] ?? null,
                    'qty'         => $item['qty'] ?? null,
                    'description' => $item['description'] ?? null,
                ]);
            }
        }

        // Handle image deletions
        if ($request->has('delete_images')) {
            $imagesToDelete = VoucherImage::whereIn('id', $request->delete_images)
                ->where('voucher_id', $voucher->id)
                ->get();
            foreach ($imagesToDelete as $delImg) {
                $filePath = public_path($delImg->path);
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
                $delImg->delete();
            }
        }

        // Handle new image uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $imageFile) {
                if ($imageFile && $imageFile->isValid()) {
                    $filename = uniqid() . '_' . $imageFile->getClientOriginalName();
                    $destinationPath = public_path('uploads/voucher-images/' . $voucher->id);
                    $imageFile->move($destinationPath, $filename);
                    
                    VoucherImage::create([
                        'voucher_id'    => $voucher->id,
                        'path'          => 'uploads/voucher-images/' . $voucher->id . '/' . $filename,
                        'original_name' => $imageFile->getClientOriginalName(),
                    ]);
                }
            }
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'download_url' => route('voucher.reprint', $voucher),
                'redirect_url' => route('voucher.history'),
            ]);
        }

        return $this->renderPdf($voucher);
    }

    public function destroy(Voucher $voucher)
    {
        if ($redirect = $this->requireAuth()) return $redirect;

        // Check permission (only owner or admin)
        if (!Auth::user()->isAdmin() && $voucher->user_id !== Auth::id()) {
            abort(403);
        }

        // Delete associated files inside public uploads
        $uploadsPath = public_path('uploads/voucher-images/' . $voucher->id);
        if (file_exists($uploadsPath)) {
            // Delete all files in directory first
            $files = glob($uploadsPath . '/*');
            foreach ($files as $file) {
                if (is_file($file)) {
                    unlink($file);
                }
            }
            rmdir($uploadsPath);
        }

        // Delete relations and voucher
        $voucher->items()->delete();
        $voucher->images()->delete();
        $voucher->delete();

        return redirect()->back()->with('success', t('تم حذف السند بنجاح.'));
    }
}

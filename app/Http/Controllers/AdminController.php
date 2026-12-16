<?php

namespace App\Http\Controllers;

use App\Mail\AccountActivatedMail;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    private function requireAdmin()
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized');
        }
    }

    public function dashboard()
    {
        $this->requireAdmin();

        $users = User::where('role', 'user')
                     ->withCount('vouchers')
                     ->orderBy('created_at', 'desc')
                     ->get();

        $pendingCount  = $users->where('is_approved', false)->count();
        $totalVouchers = Voucher::count();

        return view('admin.dashboard', compact('users', 'totalVouchers', 'pendingCount'));
    }

    public function approveUser(User $user)
    {
        $this->requireAdmin();

        if ($user->isAdmin()) {
            return back()->with('error', t('لا يمكن تغيير حالة حساب المدير.'));
        }

        $user->is_approved = !$user->is_approved;
        $user->save();

        if ($user->is_approved) {
            // Send activation email to user
            try {
                Mail::to($user->email)->send(new AccountActivatedMail($user));
            } catch (\Throwable $e) {
                Log::error('Activation Mail Error: ' . $e->getMessage());
            }
            $message = t('تم تفعيل حساب :name وإرسال بريد التفعيل.', ['name' => $user->name]);
        } else {
            $message = t('تم إلغاء تفعيل حساب :name.', ['name' => $user->name]);
        }

        return back()->with('success', $message);
    }

    public function userVouchers(User $user)
    {
        $this->requireAdmin();

        $vouchers = $user->vouchers()->orderBy('voucher_number', 'desc')->get();

        return view('admin.user_vouchers', compact('user', 'vouchers'));
    }

    public function deleteUser(User $user)
    {
        $this->requireAdmin();

        if ($user->isAdmin()) {
            return back()->with('error', t('لا يمكن حذف حساب المدير.'));
        }

        $user->delete();
        return redirect()->route('admin.dashboard')->with('success', t('تم حذف المستخدم بنجاح.'));
    }

    public function allVouchers()
    {
        $this->requireAdmin();

        $vouchers = Voucher::with('user')
            ->withCount('images')
            ->orderBy('voucher_number', 'desc')
            ->get();

        $customerNames = Voucher::distinct()->orderBy('customer_name')->pluck('customer_name');

        return view('admin.all_vouchers', compact('vouchers', 'customerNames'));
    }

    public function voucherStatus(Request $request)
    {
        $this->requireAdmin();

        $filter = $request->query('status', $request->query('filter', 'all'));
        if (!in_array($filter, ['all', 'done', 'pending'], true)) {
            $filter = 'all';
        }

        $allVouchers = Voucher::with('user')
            ->withCount('images')
            ->orderBy('voucher_number', 'desc')
            ->get();

        $doneCount    = $allVouchers->filter(fn ($v) => $v->isDone())->count();
        $pendingCount = $allVouchers->count() - $doneCount;

        $vouchers = match ($filter) {
            'done'    => $allVouchers->filter(fn ($v) => $v->isDone())->values(),
            'pending' => $allVouchers->filter(fn ($v) => !$v->isDone())->values(),
            default   => $allVouchers,
        };

        return view('admin.voucher_status', compact('vouchers', 'filter', 'doneCount', 'pendingCount'));
    }

    public function updateVoucherStatus(Request $request, Voucher $voucher)
    {
        $this->requireAdmin();

        $data = $request->validate([
            'status' => 'required|in:pending,done',
        ]);

        $voucher->status = $data['status'];
        $voucher->save();

        return back()->with('success', $voucher->isDone()
            ? t('تم تحديد السند كـ «تم العمل عليها».')
            : t('تم إرجاع السند إلى «لم يتم العمل عليها».'));
    }
    public function createUser()
    {
        $this->requireAdmin();
        return view('admin.create_user');
    }

    public function storeUser(Request $request)
    {
        $this->requireAdmin();

        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'required|string|max:20',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:user,admin',
        ]);

        User::create([
            'name'        => $data['name'],
            'email'       => $data['email'],
            'phone'       => $data['phone'],
            'password'    => Hash::make($data['password']),
            'role'        => $data['role'],
            'is_approved' => true, // Admin-created accounts are auto-approved
        ]);

        return redirect()->route('admin.dashboard')->with('success', t('تم إنشاء الحساب بنجاح وهو مفعل الآن.'));
    }

    public function deleteVoucher(Voucher $voucher)
    {
        $this->requireAdmin();

        // Delete associated files inside public uploads
        $uploadsPath = public_path('uploads/voucher-images/' . $voucher->id);
        if (file_exists($uploadsPath)) {
            $files = glob($uploadsPath . '/*');
            foreach ($files as $file) {
                if (is_file($file)) {
                    unlink($file);
                }
            }
            rmdir($uploadsPath);
        }

        // Delete relations and record
        $voucher->items()->delete();
        $voucher->images()->delete();
        $voucher->delete();

        return back()->with('success', t('تم حذف السند بنجاح.'));
    }
}

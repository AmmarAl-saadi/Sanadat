<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    private function requireAuth()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        return null;
    }

    private function requireAdmin()
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized');
        }
    }

    public function index()
    {
        if ($redirect = $this->requireAuth()) return $redirect;

        $user = Auth::user();

        if ($user->isAdmin()) {
            $tasks = Task::with(['assignedUser', 'creator'])
                ->orderBy('is_completed')
                ->orderByDesc('created_at')
                ->get();
            $employees = User::where('role', 'user')
                ->orderBy('name')
                ->get();
            // العملاء من السندات: لكل اسم عميل نجيب أول قيمة شكلها رقم هاتف
            // (حقل المستلم قد يحتوي اسم شخص، فندور على قيمة فيها 7 أرقام على الأقل)
            $isPhone = fn($s) => $s && preg_match_all('/\d/', $s) >= 7;
            $customers = Voucher::select('customer_name', 'recipient_name', 'created_at')
                ->orderByDesc('created_at')
                ->get()
                ->groupBy('customer_name')
                ->map(function ($group) use ($isPhone) {
                    $withPhone = $group->first(fn($v) => $isPhone($v->recipient_name));
                    return ['n' => $group->first()->customer_name, 'p' => $withPhone?->recipient_name];
                })
                ->values();
        } else {
            $tasks = Task::with('creator')
                ->where('assigned_to', $user->id)
                ->orderBy('is_completed')
                ->orderByDesc('created_at')
                ->get();
            $employees = collect();
            $customers = collect();
        }

        return view('tasks.index', compact('tasks', 'employees', 'customers'));
    }

    public function store(Request $request)
    {
        $this->requireAdmin();

        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string',
            'customer_phone' => 'nullable|string|max:20',
            'assigned_to'    => 'required|exists:users,id',
            'due_date'       => 'nullable|date',
        ]);

        Task::create([
            'title'          => $data['title'],
            'description'    => $data['description'] ?? null,
            'customer_phone' => $data['customer_phone'] ?? null,
            'assigned_to'    => $data['assigned_to'],
            'created_by'     => Auth::id(),
            'due_date'       => $data['due_date'] ?? null,
        ]);

        return back()->with('success', t('تم إضافة المهمة بنجاح.'));
    }

    public function update(Request $request, Task $task)
    {
        $this->requireAdmin();

        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string',
            'customer_phone' => 'nullable|string|max:20',
            'assigned_to'    => 'required|exists:users,id',
            'due_date'       => 'nullable|date',
        ]);

        $task->update([
            'title'          => $data['title'],
            'description'    => $data['description'] ?? null,
            'customer_phone' => $data['customer_phone'] ?? null,
            'assigned_to'    => $data['assigned_to'],
            'due_date'       => $data['due_date'] ?? null,
        ]);

        return back()->with('success', t('تم تعديل المهمة بنجاح.'));
    }

    public function toggle(Task $task)
    {
        if ($redirect = $this->requireAuth()) return $redirect;

        $user = Auth::user();

        if (!$user->isAdmin() && $task->assigned_to !== $user->id) {
            abort(403);
        }

        $task->is_completed = !$task->is_completed;
        $task->completed_at = $task->is_completed ? now() : null;
        $task->save();

        return back()->with('success', $task->is_completed ? t('تم تحديد المهمة كمنجزة.') : t('تم إعادة فتح المهمة.'));
    }

    public function destroy(Task $task)
    {
        $this->requireAdmin();

        $task->delete();

        return back()->with('success', t('تم حذف المهمة بنجاح.'));
    }
}

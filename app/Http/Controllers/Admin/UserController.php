<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::withCount('orders')
            ->withSum(['orders as spent' => fn ($q) => $q->where('status', '!=', 'cancelled')], 'total')
            ->when($request->role, fn ($q, $r) => $q->where('role', $r))
            ->when($request->q, fn ($q, $t) => $q->where(function ($w) use ($t) {
                $w->where('name', 'like', "%{$t}%")
                  ->orWhere('email', 'like', "%{$t}%")
                  ->orWhere('phone', 'like', "%{$t}%");
            }))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create', [
            'user' => new User(['role' => 'customer', 'is_active' => true]),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'nullable|string|max:20',
            'role'     => ['required', Rule::in(['customer', 'admin'])],
            'password' => 'required|string|min:8|confirmed',
        ]);

        $data['password']  = Hash::make($data['password']);
        $data['is_active'] = $request->boolean('is_active');

        User::create($data);

        return redirect()->route('admin.users.index')->with('success', 'បានបន្ថែមអ្នកប្រើប្រាស់');
    }

    public function show(User $user)
    {
        $orders = $user->orders()->latest()->paginate(10);

        return view('admin.users.show', compact('user', 'orders'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'phone'    => 'nullable|string|max:20',
            'role'     => ['required', Rule::in(['customer', 'admin'])],
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        $data['is_active'] = $request->boolean('is_active');

        // ការពារ Admin មិនឲ្យចាក់សោខ្លួនឯង
        if ($user->id === auth()->id()) {
            $data['role']      = 'admin';
            $data['is_active'] = true;
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'បានកែប្រែអ្នកប្រើប្រាស់');
    }

    public function toggle(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'មិនអាចផ្អាកគណនីខ្លួនឯងបានទេ');
        }

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', $user->is_active ? 'បានបើកគណនី' : 'បានផ្អាកគណនី');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'មិនអាចលុបគណនីខ្លួនឯងបានទេ');
        }

        // orders មាន cascadeOnDelete → លុប user នឹងលុបប្រវត្តិកម្មង់ទាំងអស់
        if ($user->orders()->exists()) {
            return back()->with('error', 'អ្នកប្រើនេះមានប្រវត្តិកម្មង់ មិនអាចលុបបានទេ។ សូមប្រើ "ផ្អាក" វិញ។');
        }

        $user->delete();

        return back()->with('success', 'បានលុបអ្នកប្រើប្រាស់');
    }
}
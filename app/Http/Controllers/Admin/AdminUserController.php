<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::withCount(['kendaraans'])
            ->when(request('search'), function ($q) {
                $q->where('name', 'like', '%' . request('search') . '%')
                    ->orWhere('email', 'like', '%' . request('search') . '%');
            })
            ->when(request('role') && request('role') !== 'semua', function ($q) {
                $q->where('role', request('role'));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('pages.admin.users.index', compact('users'));
    }

    public function show($id)
    {
        $user = User::with(['kendaraans'])->findOrFail($id);
        return view('pages.admin.users.show', compact('user'));
    }

    public function updateRole(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|in:user,operator,admin',
        ]);

        $user = User::findOrFail($id);
        $user->update(['role' => $request->role]);

        return back()->with('success', 'Role user berhasil diubah.');
    }
}

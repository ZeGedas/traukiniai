<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('id', '!=', auth()->id());

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'LIKE', "%$search%")
                    ->orWhere('last_name', 'LIKE', "%$search%")
                    ->orWhere('email', 'LIKE', "%$search%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('active')) {
            $query->where('active', $request->active);
        }

        $users = $query->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users'));
    }


    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:user,worker,admin',
        ]);

        $user->update([
            'role' => $request->role
        ]);

        return back()->with('success', 'Rolė pakeista.');
    }

    public function active(User $user)
    {
        // invert: 1 -> 0, 0 -> 1
        $user->active = $user->active ? 0 : 1;
        $user->save();

        return back()->with(
            'success',
            $user->active ? 'Vartotojas atblokuotas.' : 'Vartotojas užblokuotas.'
        );
    }

    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('success', 'Vartotojas ištrintas.');
    }
}

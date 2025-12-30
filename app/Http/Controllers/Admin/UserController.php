<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        if ($user->role == 1) {
            return back()->with('error', 'Cannot delete an Admin account!');
        }
        $user->delete();
        return back()->with('success', 'User deleted successfully!');
    }
}

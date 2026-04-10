<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UsersExport;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'admin')->orderBy('id')->get();
        return view('admin.users.index', compact('users'));
    }

    public function operator()
    {
        $users = User::where('role', 'operator')->orderBy('id')->get();
        return view('admin.users.operator', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $authUser = auth()->user();

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
        ];

        if ($authUser->role === 'admin') {
            $rules['role'] = 'required|in:admin,operator';
        }

        $data = $request->validate($rules);

        $roleToSave = ($authUser->role === 'admin') ? $data['role'] : 'operator';

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $roleToSave,
            'password' => Str::random(12),
        ]);

        $prefix = substr($user->email, 0, 4);
        $plain = $prefix . $user->id;

        $user->password = $plain; 
        $user->plain_password = $plain;
        $user->save();

        $request->session()->flash('new_password', $plain);
        $request->session()->flash('success', 'User created successfully.');

        if ($authUser->role === 'operator') {
            return redirect('/admin/users/operator'); 
        }

        return redirect('/admin/users');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ];

        $validated = $request->validate($rules);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if ($request->filled('new_password')) {
            $user->password = $request->input('new_password');
            $user->plain_password = null;
            $user->save();
            $request->session()->flash('updated_password', $request->input('new_password'));
            $request->session()->flash('success', 'User updated and password changed.');
        } else {
            $user->save();
            $request->session()->flash('success', 'User updated.');
        }

        if ($user->role === 'operator') {
            return redirect('/admin/users/operator');
        }

        return redirect('/admin/users');
    }

    public function operatorEdit()
    {
        $user = auth()->user();
        return view('operator.users.edit', compact('user'));
    }

    public function operatorUpdate(Request $request)
    {
        $user = auth()->user();

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ];

        $validated = $request->validate($rules);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if ($request->filled('new_password')) {
            $user->password = $request->input('new_password');
            $user->plain_password = null;
            $user->save();
            $request->session()->flash('updated_password', $request->input('new_password'));
            $request->session()->flash('success', 'Account updated and password changed.');
        } else {
            $user->save();
            $request->session()->flash('success', 'Account updated.');
        }

        return redirect('/operator/users/edit');
    }

    public function destroy(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $role = $user->role;
        $user->delete();
        $request->session()->flash('success', 'User deleted.');

        if ($role === 'operator') {
            return redirect('/admin/users/operator');
        }

        return redirect('/admin/users');
    }

    public function export(Request $request)
    {
        $role = $request->query('role', 'admin');
        $users = User::where('role', $role)->orderBy('id')->get();

        $filename = $role . '_users_' . date('Ymd_His') . '.xlsx';
        return Excel::download(new UsersExport($users), $filename);
    }

    public function resetPassword(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $plain = substr($user->email, 0, 4) . $user->id;
        $user->password = $plain;
        $user->plain_password = $plain;
        $user->save();

        $request->session()->flash('new_password', $plain);
        $request->session()->flash('success', 'Password reset successfully.');

        return redirect('/admin/users/operator');
    }
}
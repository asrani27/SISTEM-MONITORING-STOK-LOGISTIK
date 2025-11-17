<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AdminDesa;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AdminDesaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $adminDesas = AdminDesa::with('user')->paginate(10);
        return view('bpbd.desa.index', compact('adminDesas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('bpbd.desa.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'username' => 'required|string|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'desa' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => 'admin_desa',
        ]);

        // Create admin desa
        AdminDesa::create([
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'desa' => $request->desa,
            'user_id' => $user->id,
        ]);

        return redirect()->route('bpbd.desa.index')
            ->with('success', 'Admin Desa berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $adminDesa = AdminDesa::with('user')->findOrFail($id);
        return view('bpbd.desa.show', compact('adminDesa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $adminDesa = AdminDesa::with('user')->findOrFail($id);
        return view('bpbd.desa.edit', compact('adminDesa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $adminDesa = AdminDesa::findOrFail($id);
        $user = $adminDesa->user;

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'desa' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Update user
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->username,
        ]);

        // Update password if provided
        if ($request->filled('password')) {
            $user->update([
                'password' => Hash::make($request->password),
            ]);
        }

        // Update admin desa
        $adminDesa->update([
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'desa' => $request->desa,
        ]);

        return redirect()->route('bpbd.desa.index')
            ->with('success', 'Admin Desa berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $adminDesa = AdminDesa::findOrFail($id);
        $user = $adminDesa->user;

        // Delete admin desa (will cascade delete user due to foreign key constraint)
        $adminDesa->delete();
        // Also delete the user
        $user->delete();

        return redirect()->route('bpbd.desa.index')
            ->with('success', 'Admin Desa berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class StaffController extends Controller
{
    /**
     * Display a listing of all staff.
     */
    public function index()
    {
        $staff = Pengguna::where('peran', 'karyawan')->get();
        return view('admin.staff.index', compact('staff'));
    }

    /**
     * Show the form for creating a new staff.
     */
    public function create()
    {
        return view('admin.staff.create');
    }

    /**
     * Store a newly created staff in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pengguna' => ['required', 'string', 'max:50', 'unique:pengguna'],
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:pengguna'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'nomor_telepon' => ['nullable', 'string', 'max:20'],
        ]);

        $staff = Pengguna::create([
            'nama_pengguna' => $request->nama_pengguna,
            'nama_lengkap' => $request->nama_lengkap,
            'email' => $request->email,
            'kata_sandi' => Hash::make($request->password),
            'nomor_telepon' => $request->nomor_telepon,
            'peran' => 'karyawan', // HANYA BISA BUAT KARYAWAN
            'aktif' => true,
        ]);

        return redirect()->route('admin.staff.index')
            ->with('success', 'Akun staff berhasil dibuat. Username: ' . $request->nama_pengguna);
    }

    /**
     * Display the specified staff.
     */
    public function show($id)
    {
        $staff = Pengguna::where('peran', 'karyawan')->findOrFail($id);
        return view('admin.staff.show', compact('staff'));
    }

    /**
     * Show the form for editing the specified staff.
     */
    public function edit($id)
    {
        $staff = Pengguna::where('peran', 'karyawan')->findOrFail($id);
        return view('admin.staff.edit', compact('staff'));
    }

    /**
     * Update the specified staff in storage.
     */
    public function update(Request $request, $id)
    {
        $staff = Pengguna::where('peran', 'karyawan')->findOrFail($id);

        $request->validate([
            'nama_pengguna' => ['required', 'string', 'max:50', 'unique:pengguna,nama_pengguna,' . $id],
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:pengguna,email,' . $id],
            'nomor_telepon' => ['nullable', 'string', 'max:20'],
            'aktif' => ['boolean'],
        ]);

        $staff->update([
            'nama_pengguna' => $request->nama_pengguna,
            'nama_lengkap' => $request->nama_lengkap,
            'email' => $request->email,
            'nomor_telepon' => $request->nomor_telepon,
            'aktif' => $request->has('aktif'),
        ]);

        // Update password jika diisi
        if ($request->filled('password')) {
            $request->validate([
                'password' => ['confirmed', Rules\Password::defaults()],
            ]);
            $staff->update([
                'kata_sandi' => Hash::make($request->password),
            ]);
        }

        return redirect()->route('admin.staff.index')
            ->with('success', 'Akun staff berhasil diperbarui.');
    }

    /**
     * Remove the specified staff from storage.
     */
    public function destroy($id)
    {
        $staff = Pengguna::where('peran', 'karyawan')->findOrFail($id);
        $staff->delete();

        return redirect()->route('admin.staff.index')
            ->with('success', 'Akun staff berhasil dihapus.');
    }

    /**
     * Toggle staff active status.
     */
    public function toggleStatus($id)
    {
        $staff = Pengguna::where('peran', 'karyawan')->findOrFail($id);
        $staff->update([
            'aktif' => !$staff->aktif
        ]);

        $status = $staff->aktif ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->route('admin.staff.index')
            ->with('success', "Akun staff berhasil {$status}.");
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AnggotaDprd;
use App\Models\Komisi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('anggotaDprd.komisi')->orderByDesc('created_at')->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $komisi = Komisi::all();
        return view('admin.users.create', compact('komisi'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,staf,anggota',
            'jabatan' => 'nullable|string',
            // Anggota fields
            'nik' => 'required_if:role,anggota|nullable|string|size:16',
            'fraksi' => 'required_if:role,anggota|nullable|string',
            'komisi_id' => 'required_if:role,anggota|nullable|exists:komisi,id',
            'no_hp' => 'nullable|string',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'jabatan' => $validated['jabatan'] ?? null,
        ]);

        if ($validated['role'] === 'anggota') {
            AnggotaDprd::create([
                'user_id' => $user->id,
                'nama' => $validated['name'],
                'nik' => $validated['nik'],
                'fraksi' => $validated['fraksi'],
                'komisi_id' => $validated['komisi_id'],
                'no_hp' => $validated['no_hp'] ?? null,
                'email' => $validated['email'],
            ]);
        }

        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $user = User::with('anggotaDprd')->findOrFail($id);
        $komisi = Komisi::all();
        return view('admin.users.edit', compact('user', 'komisi'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $id,
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:admin,staf,anggota',
            'is_active' => 'boolean',
            'jabatan' => 'nullable|string',
        ]);

        $user->update([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'is_active' => $request->boolean('is_active'),
            'jabatan' => $validated['jabatan'] ?? null,
        ]);

        if ($validated['password']) {
            $user->update(['password' => Hash::make($validated['password'])]);
        }

        if ($validated['role'] === 'anggota') {
            $anggotaData = $request->validate([
                'nik' => 'required|string|size:16',
                'fraksi' => 'required|string',
                'komisi_id' => 'required|exists:komisi,id',
                'no_hp' => 'nullable|string',
            ]);
            $anggotaData['nama'] = $validated['name'];
            $anggotaData['email'] = $validated['email'];
            
            \App\Models\AnggotaDprd::updateOrCreate(
                ['user_id' => $user->id],
                $anggotaData
            );
        }

        return redirect()->route('admin.users.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus.');
    }
}

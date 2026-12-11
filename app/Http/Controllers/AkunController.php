<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AkunController extends Controller
{
    public function index(Request $request): View
    {
        $akunEdit = null;

        if ($request->filled('edit')) {
            $akunEdit = User::findOrFail(
                $request->integer('edit')
            );
        }

        $users = User::query()
            ->orderBy('role')
            ->orderBy('nama')
            ->get();

        return view('akun.index', compact(
            'users',
            'akunEdit'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:100',
            ],
            'email' => [
                'required',
                'email',
                'max:150',
                'unique:users,email',
            ],
            'no_hp' => [
                'nullable',
                'string',
                'max:20',
            ],
            'role' => [
                'required',
                Rule::in([
                    'masyarakat',
                    'petugas',
                    'admin',
                ]),
            ],
            'password' => [
                'required',
                'string',
                'min:6',
            ],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
        ]);

        User::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'] ?? null,
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('akun.index')
            ->with('success', 'Akun berhasil ditambahkan.');
    }

    public function update(
        Request $request,
        User $user
    ): RedirectResponse {
        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:100',
            ],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')
                    ->ignore($user->id),
            ],
            'no_hp' => [
                'nullable',
                'string',
                'max:20',
            ],
            'role' => [
                'required',
                Rule::in([
                    'masyarakat',
                    'petugas',
                    'admin',
                ]),
            ],
            'password' => [
                'nullable',
                'string',
                'min:6',
            ],
        ]);

        if (
            auth()->id() === $user->id
            && $validated['role'] !== 'admin'
        ) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Admin tidak dapat mengubah role akun sendiri.'
                );
        }

        $data = [
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'] ?? null,
            'role' => $validated['role'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make(
                $validated['password']
            );
        }

        $user->update($data);

        return redirect()
            ->route('akun.index')
            ->with(
                'success',
                'Perubahan akun berhasil disimpan.'
            );
    }

    public function destroy(User $user): RedirectResponse
    {
        if (auth()->id() === $user->id) {
            return redirect()
                ->route('akun.index')
                ->with(
                    'error',
                    'Kamu tidak dapat menghapus akun sendiri.'
                );
        }

        $user->delete();

        return redirect()
            ->route('akun.index')
            ->with('success', 'Akun berhasil dihapus.');
    }
}
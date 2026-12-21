<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\User;
use App\Support\Pesan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $users = User::query()
            ->when($q !== '', fn ($x) => $x->where(fn ($w) => $w->where('nama', 'like', "%{$q}%")->orWhere('username', 'like', "%{$q}%")))
            ->when($request->query('role'), fn ($x, $role) => $x->where('role', $role))
            ->orderBy('nama')
            ->limit(1000)->get();

        return view('admin.users.index', compact('users', 'q'));
    }

    public function create()
    {
        return view('admin.users.form', ['user' => new User(['role' => 'peminjam', 'status' => 'aktif'])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), Pesan::umum(), Pesan::atribut());
        $user = User::create($data);

        LogAktivitas::catat("Menambah user {$user->username}");

        return redirect()->route('admin.users.index')->with('sukses', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('admin.users.form', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate($this->rules($user), Pesan::umum(), Pesan::atribut());

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);
        LogAktivitas::catat("Mengubah user {$user->username}");

        return redirect()->route('admin.users.index')->with('sukses', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ((int) $user->id_user === (int) auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang dipakai.');
        }

        try {
            $user->delete();
            LogAktivitas::catat("Menghapus user {$user->username}");

            return back()->with('sukses', 'User berhasil dihapus.');
        } catch (QueryException $e) {
            if (! Pesan::masihDipakai($e)) {
                throw $e;
            }

            // Sudah punya riwayat transaksi: nonaktifkan saja
            $user->update(['status' => 'nonaktif']);
            LogAktivitas::catat("Menonaktifkan user {$user->username}");

            return back()->with('sukses', 'User sudah punya riwayat transaksi, jadi dinonaktifkan (tidak dihapus).');
        }
    }

    private function rules(?User $user = null): array
    {
        return [
            'nama'     => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', Rule::unique('users', 'username')->ignore($user?->id_user, 'id_user')],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:6'],
            'email'    => ['nullable', 'email', 'max:100'],
            'no_hp'    => ['nullable', 'string', 'max:20'],
            'alamat'   => ['nullable', 'string'],
            'role'     => ['required', Rule::in(['admin', 'petugas', 'peminjam'])],
            'status'   => ['required', Rule::in(['aktif', 'nonaktif'])],
        ];
    }
}

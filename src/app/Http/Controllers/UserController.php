<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    private const LEVEL = ['karyawan', 'admin', 'pemilik'];

    public function index(Request $request)
    {
        $daftarUser = User::when($request->q, function ($query, $q) {
                $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")
                                            ->orWhere('username', 'like', "%{$q}%"));
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('user.index', compact('daftarUser'));
    }

    public function create()
    {
        return view('user.form', ['user' => new User(), 'daftarLevel' => self::LEVEL]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'username' => ['required', 'alpha_dash', 'max:50', 'unique:users,username'],
            'level'    => ['required', Rule::in(self::LEVEL)],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        User::create($data);

        return redirect()->route('user.index')->with('sukses', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('user.form', ['user' => $user, 'daftarLevel' => self::LEVEL]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'username' => [
                'required', 'alpha_dash', 'max:50',
                Rule::unique('users', 'username')->ignore($user->id_user, 'id_user'),
            ],
            'level'    => ['required', Rule::in(self::LEVEL)],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        // admin tidak boleh menurunkan level dirinya sendiri
        if ($user->is($request->user()) && $data['level'] !== 'admin') {
            return back()->withInput()->with('gagal', 'Anda tidak bisa mengubah level akun Anda sendiri.');
        }

        // password kosong = tidak diganti
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('user.index')->with('sukses', 'User berhasil diubah.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            return back()->with('gagal', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }

        $punyaRiwayat = $user->transaksiMasuk()->exists()
            || $user->transaksiKeluar()->exists()
            || $user->transaksiMutasi()->exists()
            || $user->opnameDibuat()->exists();

        if ($punyaRiwayat) {
            return back()->with('gagal', 'User tidak bisa dihapus karena sudah punya riwayat transaksi.');
        }

        $user->delete();

        return redirect()->route('user.index')->with('sukses', 'User berhasil dihapus.');
    }
}
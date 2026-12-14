@extends('layouts.app')

@section('title', $user->exists ? 'Ubah User' : 'Tambah User')

@section('content')
<h4 class="mb-3">{{ $user->exists ? 'Ubah' : 'Tambah' }} User</h4>

<div class="card" style="max-width: 600px">
    <div class="card-body">
        <form method="POST"
              action="{{ $user->exists ? route('user.update', $user) : route('user.store') }}">
            @csrf
            @if ($user->exists)
                @method('PUT')
            @endif

            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                       class="form-control @error('name') is-invalid @enderror">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" value="{{ old('username', $user->username) }}"
                       class="form-control @error('username') is-invalid @enderror">
                @error('username')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Level</label>
                <select name="level" class="form-select @error('level') is-invalid @enderror">
                    @foreach ($daftarLevel as $level)
                        <option value="{{ $level }}" @selected(old('level', $user->level) === $level)>
                            {{ ucfirst($level) }}
                        </option>
                    @endforeach
                </select>
                @error('level')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Password
                    @if ($user->exists)
                        <span class="text-muted">(kosongkan jika tidak diganti)</span>
                    @endif
                </label>
                <input type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Ulangi Password</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('user.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
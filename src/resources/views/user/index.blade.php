@extends('layouts.app')

@section('title', 'User')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">User</h4>
    <a href="{{ route('user.create') }}" class="btn btn-primary">+ Tambah User</a>
</div>

<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau username...">
        <button class="btn btn-outline-secondary">Cari</button>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 60px">#</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Level</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarUser as $u)
                    <tr>
                        <td>{{ $daftarUser->firstItem() + $loop->index }}</td>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->username }}</td>
                        <td><span class="badge text-bg-secondary">{{ $u->level }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('user.edit', $u) }}" class="btn btn-sm btn-warning">Ubah</a>
                            @unless ($u->is(auth()->user()))
                                <form method="POST" action="{{ route('user.destroy', $u) }}" class="d-inline"
                                      onsubmit="return confirm('Yakin hapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            @endunless
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $daftarUser->links() }}</div>
@endsection

@extends('layouts.app')

@section('title', 'Manajemen Pengguna & Kurator | Konsol Admin')

@section('content')
<div class="container py-4 py-lg-5">
    @include('partials.admin-nav')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
        <div>
            <h1 class="h3 mb-1">Manajemen Pengguna Komunitas &amp; Kurator</h1>
            <p class="small text-muted-toba mb-0">Sistem menggunakan 2 peran: Pengguna Komunitas (Wisatawan / Warga Lokal) dan Dewan Kurator Admin.</p>
        </div>
        <button type="button" class="btn btn-maroon btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPengguna">
            + Tambah Pengguna Baru
        </button>
    </div>

    @if($errors->any())
        <div class="alert alert-danger small mb-4" role="alert">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="surface-flat p-3 p-md-4">
        <table class="table align-middle small table-mobile-cards mb-0">
            <thead>
                <tr>
                    <th>Nama Pengguna</th>
                    <th>Email</th>
                    <th>Peran Sistem</th>
                    <th>Latar Belakang &amp; Poin</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($penggunas as $u)
                    <tr>
                        <td data-label="Nama"><strong>{{ $u->nama }}</strong></td>
                        <td data-label="Email">{{ $u->email }}</td>
                        <td data-label="Peran">
                            <span class="badge-otentik">{{ $u->isAdmin() ? 'Admin Kurator' : 'Pengguna Komunitas' }}</span>
                        </td>
                        <td data-label="Reputasi">
                            {{ $u->tipe_penilai === 'lokal' ? 'Warga Lokal (1.5x)' : 'Wisatawan (1.0x)' }}
                            | {{ $u->poin_kontribusi ?? 0 }} poin ({{ $u->label_pangkat }})
                        </td>
                        <td data-label="Status">
                            <span class="{{ $u->is_aktif ? 'badge-halal-murni' : 'badge-non-halal' }}">
                                {{ $u->is_aktif ? 'Aktif' : 'Dinonaktifkan' }}
                            </span>
                        </td>
                        <td data-label="Aksi" class="text-end">
                            <div class="d-flex flex-wrap gap-1 justify-content-end">
                                <button type="button" class="btn btn-subtle btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditUser{{ $u->id }}">Edit</button>
                                @if($u->id !== auth()->id())
                                    <form action="{{ route('admin.pengguna.blokir', $u->id) }}" method="POST" onsubmit="return confirm('Ubah status akses akun ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-outline-maroon btn-sm">{{ $u->is_aktif ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                    </form>
                                    <form action="{{ route('admin.pengguna.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Hapus akun pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-subtle btn-sm text-danger">Hapus</button>
                                    </form>
                                @endif
                            </div>

                            <div class="modal fade text-start" id="modalEditUser{{ $u->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <form action="{{ route('admin.pengguna.update', $u->id) }}" method="POST" class="modal-content">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header">
                                            <h2 class="modal-title h5">Edit Akun: {{ $u->nama }}</h2>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="editUserNama{{ $u->id }}" class="form-label">Nama Lengkap</label>
                                                <input type="text" id="editUserNama{{ $u->id }}" name="nama" value="{{ $u->nama }}" class="form-control" required>
                                            </div>
                                            <div class="row g-2 mb-3">
                                                <div class="col-6">
                                                    <label for="editUserRole{{ $u->id }}" class="form-label">Peran Sistem (2 Peran)</label>
                                                    <select id="editUserRole{{ $u->id }}" name="role" class="form-select">
                                                        <option value="wisatawan" {{ $u->role !== 'admin' ? 'selected' : '' }}>Pengguna Komunitas</option>
                                                        <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Dewan Kurator Admin</option>
                                                    </select>
                                                </div>
                                                <div class="col-6">
                                                    <label for="editUserTipe{{ $u->id }}" class="form-label">Bobot Penilai</label>
                                                    <select id="editUserTipe{{ $u->id }}" name="tipe_penilai" class="form-select">
                                                        <option value="wisatawan" {{ $u->tipe_penilai === 'wisatawan' ? 'selected' : '' }}>Wisatawan (1.0x)</option>
                                                        <option value="lokal" {{ $u->tipe_penilai === 'lokal' ? 'selected' : '' }}>Warga Lokal (1.5x)</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <label for="editUserPoin{{ $u->id }}" class="form-label">Poin Kontribusi</label>
                                                    <input type="number" id="editUserPoin{{ $u->id }}" name="poin_kontribusi" value="{{ $u->poin_kontribusi ?? 0 }}" min="0" class="form-control">
                                                </div>
                                                @if($u->id !== auth()->id())
                                                    <div class="col-6">
                                                        <label for="editUserStatus{{ $u->id }}" class="form-label">Status Akses</label>
                                                        <select id="editUserStatus{{ $u->id }}" name="is_aktif" class="form-select">
                                                            <option value="1" {{ $u->is_aktif ? 'selected' : '' }}>Aktif</option>
                                                            <option value="0" {{ !$u->is_aktif ? 'selected' : '' }}>Nonaktif</option>
                                                        </select>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-maroon w-100">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted-toba py-4">Belum ada pengguna terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalTambahPengguna" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin.pengguna.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title h5">Tambah Akun Baru</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="addUserNama" class="form-label">Nama Lengkap</label>
                    <input type="text" id="addUserNama" name="nama" class="form-control" required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label for="addUserEmail" class="form-label">Email</label>
                        <input type="email" id="addUserEmail" name="email" class="form-control" required>
                    </div>
                    <div class="col-6">
                        <label for="addUserTelepon" class="form-label">Telepon</label>
                        <input type="text" id="addUserTelepon" name="nomor_telepon" class="form-control">
                    </div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label for="addUserRole" class="form-label">Peran Sistem (2 Peran)</label>
                        <select id="addUserRole" name="role" class="form-select" required>
                            <option value="wisatawan">Pengguna Komunitas</option>
                            <option value="admin">Dewan Kurator Admin</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label for="addUserTipe" class="form-label">Bobot Penilai</label>
                        <select id="addUserTipe" name="tipe_penilai" class="form-select" required>
                            <option value="lokal">Warga Lokal (1.5x)</option>
                            <option value="wisatawan">Wisatawan (1.0x)</option>
                        </select>
                    </div>
                </div>
                <div class="mb-2">
                    <label for="addUserPassword" class="form-label">Kata Sandi Awal (Min. 8 Karakter)</label>
                    <input type="password" id="addUserPassword" name="password" class="form-control" required minlength="8">
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-maroon w-100">Buat Akun</button>
            </div>
        </form>
    </div>
</div>
@endsection

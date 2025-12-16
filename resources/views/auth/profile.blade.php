@extends('layouts.app')

@section('title', 'Profile')
@section('page-title', 'Profile Saya')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-user me-2"></i>Informasi Profile</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="user-avatar mx-auto" style="width: 100px; height: 100px; font-size: 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
                    </div>
                    <h4 class="mt-3 mb-1">{{ auth()->user()->nama }}</h4>
                    <span class="badge bg-primary">{{ ucfirst(auth()->user()->usertype) }}</span>
                </div>

                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold">
                            <i class="fas fa-user me-1"></i>Nama Lengkap
                        </label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                               id="nama" name="nama" value="{{ old('nama', auth()->user()->nama) }}" required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">
                            <i class="fas fa-envelope me-1"></i>Email
                        </label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email', auth()->user()->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="usertype" class="form-label fw-semibold">
                            <i class="fas fa-user-tag me-1"></i>Tipe User
                        </label>
                        <input type="text" class="form-control" value="{{ ucfirst(auth()->user()->usertype) }}" readonly disabled>
                    </div>

                    <hr class="my-4">

                    <h6 class="fw-semibold mb-3">
                        <i class="fas fa-key me-1"></i>Ubah Password (Opsional)
                    </h6>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password Baru</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                               id="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Minimal 6 karakter</small>
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" class="form-control" 
                               id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru">
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Update Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-4">
                        <div class="p-3">
                            <i class="fas fa-calendar-alt fa-2x text-primary mb-2"></i>
                            <h6 class="text-muted">Bergabung Sejak</h6>
                            <p class="fw-semibold mb-0">{{ auth()->user()->created_at->format('d F Y') }}</p>
                        </div>
                    </div>
                    <div class="col-md-4 border-start border-end">
                        <div class="p-3">
                            <i class="fas fa-clock fa-2x text-success mb-2"></i>
                            <h6 class="text-muted">Terakhir Update</h6>
                            <p class="fw-semibold mb-0">{{ auth()->user()->updated_at->format('d F Y') }}</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3">
                            <i class="fas fa-user-shield fa-2x text-warning mb-2"></i>
                            <h6 class="text-muted">Status Akun</h6>
                            <p class="fw-semibold mb-0"><span class="badge bg-success">Aktif</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
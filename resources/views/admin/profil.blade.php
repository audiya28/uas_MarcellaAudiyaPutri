@extends('layouts.admin')

@section('title', 'Profil Admin')
@section('page-title', 'Profil Admin')
@section('page-subtitle', 'Kelola nama tampilan dan foto profil halaman login admin')

@section('content')
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-bottom py-3 px-4">
            <h6 class="fw-bold mb-0">Pengaturan Profil &amp; Foto Admin</h6>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-4 align-items-start">
                    <div class="col-lg-4 text-center">
                        <label for="avatar" class="form-label fw-semibold d-block text-start">Foto Profil Admin</label>
                        <div class="image-preview-box mb-3">
                            @if($user->avatar_url)
                                <img id="avatarPreview"
                                     src="{{ $user->avatar_url }}"
                                     alt="Foto Profil Admin"
                                     class="rounded-circle mb-2"
                                     style="width: 140px; height: 140px; object-fit: cover;">
                                <div id="avatarPlaceholder" class="d-none py-4 text-muted">
                                    <span class="small">Belum ada foto profil</span>
                                </div>
                            @else
                                <img id="avatarPreview"
                                     src="#"
                                     alt="Preview Foto Profil"
                                     class="rounded-circle mb-2 d-none"
                                     style="width: 140px; height: 140px; object-fit: cover;">
                                <div id="avatarPlaceholder" class="py-4 text-muted">
                                    <span class="small d-block">Belum ada foto profil</span>
                                </div>
                            @endif

                            <div id="avatarFilename" class="small text-teal fw-semibold mt-1 d-none"></div>
                        </div>

                        <input type="file"
                               id="avatar"
                               name="avatar"
                               accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                               class="form-control @error('avatar') is-invalid @enderror">
                        @error('avatar')
                            <div class="invalid-feedback d-block text-start">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-start">
                            Format: JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB. Foto ini akan tampil di halaman login admin.
                        </div>

                        @if($user->avatar)
                            <div class="form-check text-start mt-2">
                                <input class="form-check-input" type="checkbox" name="hapus_foto" value="1" id="hapus_foto">
                                <label class="form-check-label small text-danger" for="hapus_foto">
                                    Hapus foto profil saat ini
                                </label>
                            </div>
                        @endif
                    </div>

                    <div class="col-lg-8">
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">
                                Nama Lengkap <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name', $user->name) }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   maxlength="100">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="username" class="form-label fw-semibold">Username Login</label>
                            <input type="text"
                                   id="username"
                                   value="{{ $user->username }}"
                                   class="form-control"
                                   readonly
                                   disabled>
                            <div class="form-text">Username digunakan untuk masuk ke panel admin.</div>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="btn btn-teal px-4 fw-semibold">
                                <i class="bi bi-save me-1"></i> Simpan Profil
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

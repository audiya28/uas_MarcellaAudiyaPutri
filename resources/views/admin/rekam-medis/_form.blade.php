@php
    $isEdit = isset($rekamMedis);
@endphp

<div class="row g-4">
    <div class="col-lg-8">
        <div class="mb-3">
            <label for="nama_pasien" class="form-label fw-semibold">
                Nama Pasien <span class="text-danger">*</span>
            </label>
            <input type="text"
                   id="nama_pasien"
                   name="nama_pasien"
                   value="{{ old('nama_pasien', $isEdit ? $rekamMedis->nama_pasien : '') }}"
                   class="form-control @error('nama_pasien') is-invalid @enderror"
                   maxlength="100">
            @error('nama_pasien')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-7">
                <label for="dokter" class="form-label fw-semibold">
                    Dokter Pemeriksa <span class="text-danger">*</span>
                </label>
                @php
                    $selectedDokter = old('dokter', $isEdit ? $rekamMedis->dokter : '');
                @endphp
                <select id="dokter"
                        name="dokter"
                        class="form-select @error('dokter') is-invalid @enderror">
                    <option value="">-- Pilih Dokter Pemeriksa --</option>
                    @foreach($daftarDokter as $dokterItem)
                        <option value="{{ $dokterItem }}" {{ $selectedDokter === $dokterItem ? 'selected' : '' }}>
                            {{ $dokterItem }}
                        </option>
                    @endforeach
                </select>
                @error('dokter')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-5">
                <label for="tanggal_kunjungan" class="form-label fw-semibold">
                    Tanggal Kunjungan <span class="text-danger">*</span>
                </label>
                <input type="date"
                       id="tanggal_kunjungan"
                       name="tanggal_kunjungan"
                       value="{{ old('tanggal_kunjungan', $isEdit ? $rekamMedis->tanggal_kunjungan->format('Y-m-d') : date('Y-m-d')) }}"
                       class="form-control @error('tanggal_kunjungan') is-invalid @enderror">
                @error('tanggal_kunjungan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="diagnosa" class="form-label fw-semibold">
                Diagnosa Medis <span class="text-danger">*</span>
            </label>
            <textarea id="diagnosa"
                      name="diagnosa"
                      rows="5"
                      class="form-control @error('diagnosa') is-invalid @enderror"
                      placeholder="Tuliskan keluhan utama, hasil pemeriksaan, dan diagnosa pasien...">{{ old('diagnosa', $isEdit ? $rekamMedis->diagnosa : '') }}</textarea>
            @error('diagnosa')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-lg-4">
        <label for="gambar" class="form-label fw-semibold">Foto Pasien (Opsional)</label>
        <div class="image-preview-box mb-2">
            @if($isEdit && $rekamMedis->gambar_url)
                <img id="gambarPreview" src="{{ $rekamMedis->gambar_url }}" alt="Preview Foto Pasien" class="img-fluid mb-2">
                <div id="gambarPlaceholder" class="d-none py-4 text-muted">
                    <span class="small">Belum ada foto dipilih</span>
                </div>
            @else
                <img id="gambarPreview" src="#" alt="Preview Foto Pasien" class="img-fluid mb-2 d-none">
                <div id="gambarPlaceholder" class="py-4 text-muted">
                    <span class="small d-block">Belum ada foto dipilih</span>
                </div>
            @endif

            <div id="gambarFilename" class="small text-teal fw-semibold mt-1 d-none"></div>
        </div>

        <input type="file"
               id="gambar"
               name="gambar"
               accept=".jpg,.jpeg,.png,image/jpeg,image/png"
               class="form-control @error('gambar') is-invalid @enderror">
        @error('gambar')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
        <div class="form-text">
            Format diperbolehkan: JPG, JPEG, PNG. Maksimal 2 MB.
            @if($isEdit)
                Kosongkan jika tidak ingin mengganti foto saat ini.
            @endif
        </div>
    </div>
</div>

<hr class="my-4">

<div class="d-flex justify-content-between align-items-center">
    <a href="{{ route('rekam-medis.index') }}" class="btn btn-outline-secondary px-4">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
    <button type="submit" class="btn btn-teal px-4 fw-semibold">
        <i class="bi bi-save me-1"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Data' }}
    </button>
</div>

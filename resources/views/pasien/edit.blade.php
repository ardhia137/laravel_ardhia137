@extends('layouts.app')

@section('title', 'Edit Pasien')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Edit Pasien</h2>
    <a href="{{ route('pasien.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('pasien.update', $pasien) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="nama_pasien" class="form-label">Nama Pasien <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('nama_pasien') is-invalid @enderror" 
                       id="nama_pasien" name="nama_pasien" 
                       value="{{ old('nama_pasien', $pasien->nama_pasien) }}" required>
                @error('nama_pasien')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat <span class="text-danger">*</span></label>
                <textarea class="form-control @error('alamat') is-invalid @enderror" 
                          id="alamat" name="alamat" rows="3" required>{{ old('alamat', $pasien->alamat) }}</textarea>
                @error('alamat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="no_telpon" class="form-label">No Telepon <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('no_telpon') is-invalid @enderror" 
                       id="no_telpon" name="no_telpon" value="{{ old('no_telpon', $pasien->no_telpon) }}" required>
                @error('no_telpon')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="rumah_sakit_id" class="form-label">Rumah Sakit <span class="text-danger">*</span></label>
                <select class="form-select @error('rumah_sakit_id') is-invalid @enderror" 
                        id="rumah_sakit_id" name="rumah_sakit_id" required>
                    <option value="">Pilih Rumah Sakit</option>
                    @foreach($rumahSakits as $rumahSakit)
                        <option value="{{ $rumahSakit->id }}" 
                                {{ old('rumah_sakit_id', $pasien->rumah_sakit_id) == $rumahSakit->id ? 'selected' : '' }}>
                            {{ $rumahSakit->nama_rumah_sakit }}
                        </option>
                    @endforeach
                </select>
                @error('rumah_sakit_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end">
                <button type="button" class="btn btn-secondary me-2" onclick="window.history.back()">Batal</button>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection

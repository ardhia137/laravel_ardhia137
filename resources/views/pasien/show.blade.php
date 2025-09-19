@extends('layouts.app')

@section('title', 'Detail Pasien')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Detail Pasien</h2>
    <div>
        <a href="{{ route('pasien.edit', $pasien) }}" class="btn btn-warning me-2">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('pasien.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <th width="30%">ID</th>
                        <td>{{ $pasien->id }}</td>
                    </tr>
                    <tr>
                        <th>Nama Pasien</th>
                        <td>{{ $pasien->nama_pasien }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>{{ $pasien->alamat }}</td>
                    </tr>
                    <tr>
                        <th>No Telepon</th>
                        <td>{{ $pasien->no_telpon }}</td>
                    </tr>
                    <tr>
                        <th>Rumah Sakit</th>
                        <td>
                            <a href="{{ route('rumah-sakit.show', $pasien->rumahSakit) }}" 
                               class="text-decoration-none">
                                {{ $pasien->rumahSakit->nama_rumah_sakit }}
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <th>Dibuat</th>
                        <td>{{ $pasien->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Diperbarui</th>
                        <td>{{ $pasien->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header">
        <h5>Informasi Rumah Sakit</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <th width="30%">Nama</th>
                        <td>{{ $pasien->rumahSakit->nama_rumah_sakit }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>{{ $pasien->rumahSakit->alamat }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $pasien->rumahSakit->email }}</td>
                    </tr>
                    <tr>
                        <th>Telepon</th>
                        <td>{{ $pasien->rumahSakit->telepon }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

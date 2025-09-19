@extends('layouts.app')

@section('title', 'Detail Rumah Sakit')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Detail Rumah Sakit</h2>
    <div>
        <a href="{{ route('rumah-sakit.edit', $rumahSakit) }}" class="btn btn-warning me-2">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('rumah-sakit.index') }}" class="btn btn-secondary">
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
                        <td>{{ $rumahSakit->id }}</td>
                    </tr>
                    <tr>
                        <th>Nama Rumah Sakit</th>
                        <td>{{ $rumahSakit->nama_rumah_sakit }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>{{ $rumahSakit->alamat }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $rumahSakit->email }}</td>
                    </tr>
                    <tr>
                        <th>Telepon</th>
                        <td>{{ $rumahSakit->telepon }}</td>
                    </tr>
                    <tr>
                        <th>Dibuat</th>
                        <td>{{ $rumahSakit->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Diperbarui</th>
                        <td>{{ $rumahSakit->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

@if($rumahSakit->pasiens->count() > 0)
<div class="card mt-4">
    <div class="card-header">
        <h5>Daftar Pasien ({{ $rumahSakit->pasiens->count() }} pasien)</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Pasien</th>
                        <th>Alamat</th>
                        <th>No Telepon</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rumahSakit->pasiens as $pasien)
                        <tr>
                            <td>{{ $pasien->id }}</td>
                            <td>{{ $pasien->nama_pasien }}</td>
                            <td>{{ $pasien->alamat }}</td>
                            <td>{{ $pasien->no_telpon }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif
@endsection

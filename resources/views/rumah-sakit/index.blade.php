@extends('layouts.app')

@section('title', 'Data Rumah Sakit')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Rumah Sakit</h2>
    <a href="{{ route('rumah-sakit.create') }}" class="btn btn-primary">
        <i class="bi bi-plus"></i> Tambah Rumah Sakit
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Rumah Sakit</th>
                        <th>Alamat</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rumahSakits as $rumahSakit)
                        <tr id="rumah-sakit-{{ $rumahSakit->id }}">
                            <td>{{ $rumahSakit->id }}</td>
                            <td>{{ $rumahSakit->nama_rumah_sakit }}</td>
                            <td>{{ $rumahSakit->alamat }}</td>
                            <td>{{ $rumahSakit->email }}</td>
                            <td>{{ $rumahSakit->telepon }}</td>
                            <td>
                                <a href="{{ route('rumah-sakit.show', $rumahSakit) }}" 
                                   class="btn btn-sm btn-info btn-action">
                                    <i class="bi bi-eye"></i> Lihat
                                </a>
                                <a href="{{ route('rumah-sakit.edit', $rumahSakit) }}" 
                                   class="btn btn-sm btn-warning btn-action">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <button type="button" 
                                        class="btn btn-sm btn-danger delete-btn" 
                                        data-id="{{ $rumahSakit->id }}"
                                        data-name="{{ $rumahSakit->nama_rumah_sakit }}">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data rumah sakit</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Test if jQuery is loaded
    console.log('jQuery loaded:', typeof $ !== 'undefined');
    
    // Setup CSRF token for AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Delete functionality
    $('.delete-btn').on('click', function(e) {
        e.preventDefault();
        const id = $(this).data('id');
        const name = $(this).data('name');
        
        console.log('Delete button clicked for ID:', id, 'Name:', name);
        
        if (confirm(`Apakah Anda yakin ingin menghapus rumah sakit "${name}"?`)) {
            console.log('User confirmed delete');
            
            $.ajax({
                url: `/rumah-sakit/${id}`,
                type: 'DELETE',
                beforeSend: function() {
                    console.log('Sending DELETE request to:', `/rumah-sakit/${id}`);
                },
                success: function(response) {
                    console.log('Response received:', response);
                    if (response.success) {
                        $(`#rumah-sakit-${id}`).fadeOut(300, function() {
                            $(this).remove();
                        });
                        
                        // Show success message
                        const alertHtml = `
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                ${response.message}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        `;
                        $('.main-content').prepend(alertHtml);
                    } else {
                        alert('Gagal menghapus data: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', {xhr, status, error});
                    console.error('Response:', xhr.responseText);
                    alert('Terjadi kesalahan saat menghapus data: ' + error);
                }
            });
        }
    });
});
</script>
@endpush

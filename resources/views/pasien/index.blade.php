@extends('layouts.app')

@section('title', 'Data Pasien')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Pasien</h2>
    <a href="{{ route('pasien.create') }}" class="btn btn-primary">
        <i class="bi bi-plus"></i> Tambah Pasien
    </a>
</div>

<div class="card">
    <div class="card-header">
        <div class="row">
            <div class="col-md-4">
                <label for="rumah_sakit_filter" class="form-label">Filter berdasarkan Rumah Sakit:</label>
                <select class="form-select" id="rumah_sakit_filter">
                    <option value="">Semua Rumah Sakit</option>
                    @foreach($rumahSakits as $rs)
                        <option value="{{ $rs->id }}">{{ $rs->nama_rumah_sakit }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive" id="pasien-table-container">
            @include('pasien.table')
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Setup CSRF token for AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Filter functionality
    $('#rumah_sakit_filter').on('change', function() {
        const rumahSakitId = $(this).val();
        
        $.ajax({
            url: '{{ route("pasien.index") }}',
            type: 'GET',
            data: {
                rumah_sakit_id: rumahSakitId
            },
            success: function(response) {
                $('#pasien-table-container').html(response.html);
                
                // Re-bind delete event handlers
                bindDeleteEvents();
            },
            error: function(xhr) {
                alert('Terjadi kesalahan saat memfilter data');
            }
        });
    });

    // Initial bind delete events
    bindDeleteEvents();

    function bindDeleteEvents() {
        $('.delete-btn').off('click').on('click', function() {
            const id = $(this).data('id');
            const name = $(this).data('name');
            
            if (confirm(`Apakah Anda yakin ingin menghapus pasien "${name}"?`)) {
                $.ajax({
                    url: `/pasien/${id}`,
                    type: 'DELETE',
                    success: function(response) {
                        if (response.success) {
                            $(`#pasien-${id}`).fadeOut(300, function() {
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
                    error: function(xhr) {
                        alert('Terjadi kesalahan saat menghapus data');
                    }
                });
            }
        });
    }
});
</script>
@endpush

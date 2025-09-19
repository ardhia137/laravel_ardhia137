<table class="table table-striped table-hover">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Pasien</th>
            <th>Alamat</th>
            <th>No Telepon</th>
            <th>Rumah Sakit</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pasiens as $pasien)
            <tr id="pasien-{{ $pasien->id }}">
                <td>{{ $pasien->id }}</td>
                <td>{{ $pasien->nama_pasien }}</td>
                <td>{{ $pasien->alamat }}</td>
                <td>{{ $pasien->no_telpon }}</td>
                <td>{{ $pasien->rumahSakit->nama_rumah_sakit }}</td>
                <td>
                    <a href="{{ route('pasien.show', $pasien) }}" 
                       class="btn btn-sm btn-info btn-action">
                        <i class="bi bi-eye"></i> Lihat
                    </a>
                    <a href="{{ route('pasien.edit', $pasien) }}" 
                       class="btn btn-sm btn-warning btn-action">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <button type="button" 
                            class="btn btn-sm btn-danger delete-btn" 
                            data-id="{{ $pasien->id }}"
                            data-name="{{ $pasien->nama_pasien }}">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">Tidak ada data pasien</td>
            </tr>
        @endforelse
    </tbody>
</table>

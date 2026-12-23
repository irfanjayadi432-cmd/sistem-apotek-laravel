@extends('layouts.app')

@section('content')
<h2 class="text-center mb-3">Kategori Obat</h2>
<a href="{{ route('kategori.create') }}" class="btn btn-success mb-3">Tambah Kategori</a>

<table class="table table-responsive">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Keterangan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($kategoris as $kategori)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $kategori->nama_kategori }}</td>
            <td>{{ $kategori->keterangan }}</td>
            <td>
                <a href="{{ route('kategori.edit', $kategori->id_kategori) }}" class="btn btn-primary btn-sm">Edit</a>
                <form action="{{ route('kategori.destroy', $kategori->id_kategori) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection

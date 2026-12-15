@extends('layouts.app')

@section('title', 'Kategori')

@section('content')
    <h2>Kategori Laporan</h2>
    <p class="subtitle">Kategori yang masih dipakai oleh laporan tidak dapat dihapus.</p>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Jumlah Laporan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $cat)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $cat->name }}</strong></td>
                            <td>{{ $cat->laporans_count }}</td>
                            <td class="aksi">
                                <form action="{{ route('categories.destroy', $cat->id) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Hapus kategori {{ $cat->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="empty">Belum ada kategori.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
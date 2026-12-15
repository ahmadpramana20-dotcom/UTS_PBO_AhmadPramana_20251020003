@extends('layouts.app')

@section('title', 'Daftar Laporan')

@section('content')
    @php
        $adaFilter = $keyword !== '' || $categoryId || $kondisi;
    @endphp

    <h2>Daftar Laporan Kampus</h2>
    <p class="subtitle">Data laporan tersimpan di database.</p>

    {{-- Rekap singkat --}}
    <div class="stats">
        <div class="stat"><strong>{{ $total }}</strong><span>Total laporan</span></div>
        <div class="stat"><strong>{{ $totalSensitif }}</strong><span>Laporan sensitif</span></div>
        <div class="stat"><strong>{{ $totalSelesai }}</strong><span>Sudah selesai</span></div>
    </div>

    <div class="card">
        {{-- Pencarian + filter + tombol tambah --}}
        <div class="toolbar">
            <form action="{{ route('laporan.index') }}" method="GET" class="filters">
                <input type="text" name="q" value="{{ $keyword }}" placeholder="Cari kode, nama, kategori, lokasi...">

                <select name="category_id">
                    <option value="">-- Semua kategori --</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((string) $categoryId === (string) $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>

                <select name="kondisi">
                    <option value="">-- Semua kondisi --</option>
                    @foreach ($kondisiList as $k)
                        <option value="{{ $k }}" @selected($kondisi === $k)>{{ ucfirst($k) }}</option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-outline">Cari</button>
                @if ($adaFilter)
                    <a href="{{ route('laporan.index') }}" class="btn btn-outline">Reset</a>
                @endif
            </form>
            <a href="{{ route('laporan.create') }}" class="btn">+ Tambah Laporan</a>
        </div>

        @if ($daftarLaporan->isEmpty())
            <div class="empty">
                @if ($adaFilter)
                    Tidak ada laporan yang sesuai dengan pencarian atau filter yang dipilih.
                @else
                    Belum ada data laporan. Klik tombol <strong>Tambah Laporan</strong> untuk membuat yang pertama.
                @endif
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Laporan</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Jumlah (Bukti)</th>
                            <th>Kondisi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftarLaporan as $item)
                            <tr>
                                <td><strong>{{ $item->kode }}</strong></td>
                                <td>
                                    {{ $item->nama }}
                                    @if ($item->sensitif)
                                        <span class="badge badge-tinggi">Sensitif</span>
                                    @endif
                                </td>
                                <td>{{ $item->kategori }}</td>
                                <td>{{ $item->lokasi }}</td>
                                <td>{{ $item->jumlah }}</td>
                                <td><span class="badge badge-{{ $item->kondisi }}">{{ $item->kondisi }}</span></td>
                                <td class="aksi">
                                    <a href="{{ route('laporan.show', ['kode' => $item->kode]) }}" class="btn btn-outline btn-sm">Detail</a>
                                    <a href="{{ route('laporan.edit', ['kode' => $item->kode]) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('laporan.destroy', ['kode' => $item->kode]) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Hapus laporan {{ $item->kode }}? Data tidak bisa dikembalikan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <p class="result-info">
                Menampilkan {{ $daftarLaporan->firstItem() }}-{{ $daftarLaporan->lastItem() }}
                dari {{ $daftarLaporan->total() }} laporan
            </p>

            {{-- Link halaman; parameter filter otomatis ikut karena withQueryString() di controller --}}
            {{ $daftarLaporan->links() }}
        @endif
    </div>
@endsection
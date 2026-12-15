<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLaporanRequest;
use App\Http\Requests\UpdateLaporanRequest;
use App\Models\Category;
use App\Models\Laporan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanController extends Controller
{
    private const KONDISI = ['baru', 'diproses', 'selesai'];
    private const PER_HALAMAN = 10;

    /** GET /laporan - daftar dengan search, filter, dan pagination. */
    public function index(Request $request): View
    {
        $keyword    = trim((string) $request->query('q', ''));
        $categoryId = $request->query('category_id');
        $kondisi    = $request->query('kondisi');

        $daftarLaporan = Laporan::query()
            ->with('category')
            ->when($keyword !== '', function ($query) use ($keyword) {
                // Closure grouping: OR dibungkus kurung supaya filter lain tidak bocor.
                $query->where(function ($sub) use ($keyword) {
                    $sub->where('kode', 'like', "%{$keyword}%")
                        ->orWhere('nama', 'like', "%{$keyword}%")
                        ->orWhere('lokasi', 'like', "%{$keyword}%")
                        ->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%{$keyword}%"));
                });
            })
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->when($kondisi, fn ($query) => $query->where('kondisi', $kondisi))
            ->orderByDesc('id')
            ->paginate(self::PER_HALAMAN)
            ->withQueryString();

        return view('laporan.index', [
            'daftarLaporan' => $daftarLaporan,
            'keyword'       => $keyword,
            'categories'    => Category::orderBy('name')->get(),
            'categoryId'    => $categoryId,
            'kondisi'       => $kondisi,
            'kondisiList'   => self::KONDISI,
            'total'         => Laporan::count(),
            'totalSensitif' => Laporan::where('is_sensitif', true)->count(),
            'totalSelesai'  => Laporan::where('kondisi', 'selesai')->count(),
        ]);
    }

    /** GET /laporan/create */
    public function create(): View
    {
        return view('laporan.create', $this->opsiForm());
    }

    /** POST /laporan - validasi lewat StoreLaporanRequest. */
    public function store(StoreLaporanRequest $request): RedirectResponse
    {
        $laporan = Laporan::create(
            $this->susunData($request->validated(), $request->boolean('sensitif')) + [
                'kode'        => $this->buatKodeBaru(),
                'waktu_lapor' => now(),
            ]
        );

        return redirect()
            ->route('laporan.index')
            ->with('success', "Laporan {$laporan->kode} berhasil ditambahkan.");
    }

    /** GET /laporan/{kode} */
    public function show(string $kode): View|RedirectResponse
    {
        $laporan = $this->cari($kode);
        if ($laporan === null) {
            return $this->tidakDitemukan($kode);
        }

        return view('laporan.show', ['laporan' => $laporan]);
    }

    /** GET /laporan/{kode}/edit */
    public function edit(string $kode): View|RedirectResponse
    {
        $laporan = $this->cari($kode);
        if ($laporan === null) {
            return $this->tidakDitemukan($kode);
        }

        return view('laporan.edit', $this->opsiForm() + ['laporan' => $laporan]);
    }

    /** PUT/PATCH /laporan/{kode} - validasi lewat UpdateLaporanRequest. */
    public function update(UpdateLaporanRequest $request, string $kode): RedirectResponse
    {
        $laporan = $this->cari($kode);
        if ($laporan === null) {
            return $this->tidakDitemukan($kode);
        }

        $laporan->update($this->susunData($request->validated(), $request->boolean('sensitif')));

        return redirect()
            ->route('laporan.index')
            ->with('success', "Laporan {$kode} berhasil diperbarui.");
    }

    /** DELETE /laporan/{kode} */
    public function destroy(string $kode): RedirectResponse
    {
        $laporan = $this->cari($kode);
        if ($laporan === null) {
            return $this->tidakDitemukan($kode);
        }

        $laporan->delete();

        return redirect()
            ->route('laporan.index')
            ->with('success', "Laporan {$kode} berhasil dihapus.");
    }

    /* ------------------------------------------------------------------
     |  Helper privat
     * ------------------------------------------------------------------ */

    private function cari(string $kode): ?Laporan
    {
        return Laporan::with('category')->where('kode', $kode)->first();
    }

    private function tidakDitemukan(string $kode): RedirectResponse
    {
        return redirect()
            ->route('laporan.index')
            ->with('error', "Laporan dengan kode {$kode} tidak ditemukan.");
    }

    private function buatKodeBaru(): string
    {
        $terbesar = Laporan::pluck('kode')
            ->map(fn ($k) => (int) substr($k, 3))
            ->max() ?? 0;

        return sprintf('LP-%03d', $terbesar + 1);
    }

    private function susunData(array $input, bool $sensitif): array
    {
        return [
            'category_id'  => Category::where('name', $input['kategori'])->value('id'),
            'nama'         => $input['nama'],
            'lokasi'       => $input['lokasi'],
            'jumlah_bukti' => (int) $input['jumlah'],
            'kondisi'      => $input['kondisi'],
            'pelapor'      => $input['pelapor'],
            'deskripsi'    => $input['deskripsi'],
            'is_sensitif'  => $sensitif,
            'prioritas'    => $sensitif ? 'tinggi' : 'normal',
        ];
    }

    private function opsiForm(): array
    {
        return [
            'kategoriList' => Category::orderBy('id')->pluck('name')->all(),
            'kondisiList'  => self::KONDISI,
        ];
    }
}
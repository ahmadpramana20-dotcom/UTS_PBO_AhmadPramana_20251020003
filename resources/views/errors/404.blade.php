<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Data Tidak Ditemukan</title>
    <style>
        body { margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center;
               font-family: system-ui, sans-serif; background: #f1f5f9; color: #0f172a; text-align: center; }
        h1 { font-size: 4rem; margin: 0; color: #dc2626; }
        p { font-size: 1.1rem; margin: 0.5rem 0 1.5rem; }
        a { background: #0f766e; color: #fff; padding: 10px 18px; border-radius: 6px; text-decoration: none; }
    </style>
</head>
<body>
    <div>
        <h1>404</h1>
        <p>Data atau halaman yang Anda cari tidak ditemukan.</p>
        <a href="{{ route('laporan.index') }}">Kembali ke Daftar Laporan</a>
    </div>
</body>
</html>
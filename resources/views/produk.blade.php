<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>The Last Leaf - Buku Tanaman AR</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f7eedc; color: #1b4d1b; margin: 0; }
        header { text-align: center; padding: 48px 16px; }
        h1 { font-size: 2.4rem; margin: 0; }
        section { max-width: 800px; margin: 0 auto 32px; padding: 0 16px; }
        .kartu { background: #fff; border-radius: 12px; padding: 16px; margin-bottom: 12px; }
        .tombol { display: inline-block; background: #1b4d1b; color: #fff; padding: 12px 24px; border-radius: 8px; text-decoration: none; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { padding: 8px 12px; text-align: left; border-bottom: 1px solid #ddd; }
    </style>
</head>
<body>
    <header>
        <h1>The Last Leaf</h1>
        <p>Buku tanaman interaktif dengan Augmented Reality. Pindai halaman bukunya dengan aplikasi untuk melihat tanaman dalam 3D.</p>
        <a class="tombol" href="{{ asset('downloads/the-last-leaf.apk') }}">Unduh Aplikasi AR</a>
    </header>

    <section>
        <h2>Daftar Tanaman</h2>
        @forelse ($tanaman as $t)
            <div class="kartu">
                <strong>{{ $t->nama }}</strong>
                @if ($t->halaman)
                    (halaman {{ $t->halaman }})
                @endif
                <p>{{ $t->deskripsi }}</p>
            </div>
        @empty
            <p>Belum ada data tanaman.</p>
        @endforelse
    </section>

    <section>
        <h2>Papan Skor Kuis</h2>
        <table>
            <tr>
                <th>Pemain</th>
                <th>Benar</th>
                <th>Skor</th>
                <th>Ending</th>
            </tr>
            @forelse ($skor as $s)
                <tr>
                    <td>{{ $s->nama_pemain }}</td>
                    <td>{{ $s->jumlah_benar }} / 6</td>
                    <td>{{ $s->skor }}</td>
                    <td>{{ $s->ending }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada skor.</td>
                </tr>
            @endforelse
        </table>
    </section>
</body>
</html>
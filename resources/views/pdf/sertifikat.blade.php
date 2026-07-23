<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Sertifikat {{ $juara->nama_juara }}</title>
    <style>
        @page { margin: 0; }
        body {
            font-family: DejaVu Sans, sans-serif;
            margin: 0;
            color: #1b4332;
        }
        .frame {
            border: 14px solid #c1121f;
            outline: 4px solid #d4a017;
            outline-offset: -28px;
            height: 100vh;
            box-sizing: border-box;
            padding: 48px 64px;
            text-align: center;
            background: #fffdf8;
        }
        .eyebrow {
            letter-spacing: 4px;
            text-transform: uppercase;
            font-size: 12px;
            color: #c1121f;
            margin-top: 24px;
        }
        h1 {
            font-size: 42px;
            margin: 12px 0 8px;
            color: #8a0c16;
        }
        .kampung {
            font-size: 20px;
            margin-bottom: 28px;
        }
        .nama {
            font-size: 36px;
            font-weight: bold;
            margin: 18px 0 8px;
            border-bottom: 2px solid #d4a017;
            display: inline-block;
            padding: 0 24px 6px;
        }
        .meta {
            font-size: 16px;
            margin-top: 18px;
            line-height: 1.6;
        }
        .footer {
            margin-top: 48px;
            font-size: 13px;
            color: #2d6a4f;
        }
    </style>
</head>
<body>
    <div class="frame">
        <div class="eyebrow">Sertifikat Penghargaan</div>
        <h1>PIAGAM JUARA</h1>
        <div class="kampung">{{ $setting->nama_kampung }}</div>
        <p>Dengan bangga memberikan penghargaan kepada:</p>
        <div class="nama">{{ $juara->nama_juara }}</div>
        <div class="meta">
            sebagai <strong>{{ $juara->labelPeringkat() }}</strong><br>
            pada lomba <strong>{{ $juara->lomba->nama }}</strong><br>
            dalam rangka <strong>{{ $juara->lomba->event?->judul ?? 'HUT RI 17 Agustus' }}</strong>
            @if ($juara->keterangan)
                <br>{{ $juara->keterangan }}
            @endif
        </div>
        <div class="footer">
            Ditetapkan di {{ $setting->nama_kampung }}<br>
            Tanggal {{ now()->translatedFormat('d F Y') }}
        </div>
    </div>
</body>
</html>

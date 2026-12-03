<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Laporan Project Rayon')</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; margin: 20px; }
        .header { border-bottom: 2px solid #312e81; padding-bottom: 10px; margin-bottom: 16px; }
        .header h1 { margin: 0; font-size: 16px; color: #1e1b4b; }
        .header p { margin: 2px 0 0; font-size: 10px; color: #475569; }
        .meta { margin-bottom: 12px; font-size: 10px; color: #475569; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        th { background-color: #f1f5f9; font-weight: bold; font-size: 10px; text-transform: uppercase; }
        .text-right { text-align: right; }
        .summary { margin-top: 12px; font-size: 11px; }
        .footer { margin-top: 24px; font-size: 9px; color: #64748b; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SMK WIKRAMA BOGOR · SISTEM MANAJEMEN RAYON</h1>
        <p>@yield('report-subtitle')</p>
    </div>

    <div class="meta">
        Dicetak pada: {{ $generatedAt }}
    </div>

    @yield('content')

    <div class="footer">
        Dokumen dihasilkan otomatis oleh Project Rayon · SMK Wikrama Bogor
    </div>
</body>
</html>

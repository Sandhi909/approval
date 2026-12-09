<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengajuan Dokumen</title>
    <style>
        @page { margin: 28px 30px 38px; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: "DejaVu Sans", sans-serif; color: #243B53; font-size: 8.5px; line-height: 1.45; }
        .header { width: 100%; border-bottom: 2px solid #00236F; padding-bottom: 12px; margin-bottom: 16px; }
        .header td { vertical-align: middle; }
        .brand-mark { width: 34px; height: 34px; border-radius: 8px; background: #00236F; color: #ffffff; text-align: center; font-size: 17px; font-weight: bold; line-height: 34px; }
        .brand-text { padding-left: 10px; }
        .org { font-size: 12px; font-weight: bold; color: #00236F; }
        .org-sub { color: #627D98; font-size: 7.5px; letter-spacing: .6px; text-transform: uppercase; }
        .doc-title { text-align: right; color: #00236F; font-size: 13px; font-weight: bold; }
        .doc-sub { text-align: right; color: #829AB1; font-size: 7.5px; margin-top: 2px; }
        .summary { width: 100%; border-collapse: separate; border-spacing: 6px 0; margin-bottom: 14px; }
        .summary td { background: #F5F7FA; border: 1px solid #E4EAF0; border-radius: 5px; padding: 8px 10px; width: 20%; }
        .summary-label { color: #829AB1; font-size: 7px; text-transform: uppercase; letter-spacing: .6px; }
        .summary-value { color: #00236F; font-size: 14px; font-weight: bold; margin-top: 2px; }
        .summary-value.green { color: #0B6B4B; }
        .summary-value.amber { color: #B45309; }
        .summary-value.red { color: #B91C1C; }
        .meta { color: #627D98; font-size: 7.5px; margin-bottom: 8px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #00236F; color: #ffffff; font-size: 7px; text-transform: uppercase; letter-spacing: .4px; padding: 6px 5px; text-align: left; border: 1px solid #00236F; }
        table.data td { border: 1px solid #D9E2EC; padding: 5px; vertical-align: top; }
        table.data tr:nth-child(even) td { background: #FBFCFD; }
        .right { text-align: right; }
        .center { text-align: center; }
        .nowrap { white-space: nowrap; }
        .status { display: inline-block; padding: 1px 5px; border-radius: 8px; font-size: 6.5px; font-weight: bold; }
        .status-approved { background: #E3FCEF; color: #0B6B4B; }
        .status-pending { background: #FEF3C7; color: #92400E; }
        .status-rejected { background: #FEE2E2; color: #991B1B; }
        .status-draft { background: #F1F5F9; color: #475569; }
        .status-cancelled { background: #F1F5F9; color: #64748B; }
        .status-revoked { background: #FEE2E2; color: #991B1B; }
        .footer { position: fixed; bottom: -22px; left: 0; right: 0; border-top: 1px solid #D9E2EC; padding-top: 6px; color: #829AB1; font-size: 6.5px; }
        .footer .page { float: right; }
    </style>
</head>
<body>
    <table class="header">
        <tr>
            <td style="width: 42px;"><div class="brand-mark">S</div></td>
            <td class="brand-text">
                <div class="org">{{ $organization }}</div>
                <div class="org-sub">SIAP · Sistem Persetujuan Dokumen</div>
            </td>
            <td>
                <div class="doc-title">Laporan Pengajuan Dokumen</div>
                <div class="doc-sub">Periode {{ $from->translatedFormat('d F Y') }} – {{ $to->translatedFormat('d F Y') }}</div>
            </td>
        </tr>
    </table>

    <table class="summary">
        <tr>
            <td>
                <div class="summary-label">Total pengajuan</div>
                <div class="summary-value">{{ number_format($summary['total'], 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Disetujui</div>
                <div class="summary-value green">{{ number_format($summary['approved'], 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Menunggu</div>
                <div class="summary-value amber">{{ number_format($summary['pending'], 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Ditolak</div>
                <div class="summary-value red">{{ number_format($summary['rejected'], 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Nilai disetujui</div>
                <div class="summary-value">{{ format_rupiah($summary['amount']) }}</div>
            </td>
        </tr>
    </table>

    <div class="meta">
        Dicetak {{ now()->translatedFormat('d F Y, H:i') }} WIB
        @if($filters['status'] ?? null) &nbsp;&middot;&nbsp; Status: {{ \App\Enums\ApprovalStatus::tryFrom($filters['status'])?->label() ?? $filters['status'] }} @endif
        @if($filters['q'] ?? null) &nbsp;&middot;&nbsp; Pencarian: &ldquo;{{ $filters['q'] }}&rdquo; @endif
    </div>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 22px;">No</th>
                <th style="width: 82px;">Nomor</th>
                <th style="width: 50px;">Tanggal</th>
                <th style="width: 70px;">Kategori</th>
                <th>Judul Dokumen</th>
                <th style="width: 72px;">Pemohon</th>
                <th style="width: 62px;">Unit</th>
                <th style="width: 62px;">Approver</th>
                <th style="width: 64px;" class="right">Nominal</th>
                <th style="width: 50px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($requests as $index => $item)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td class="nowrap">{{ $item->request_number }}</td>
                    <td class="nowrap">{{ $item->created_at?->format('d/m/Y') }}</td>
                    <td>{{ $item->category?->name }}</td>
                    <td>{{ $item->title }}</td>
                    <td>{{ $item->requester?->name }}</td>
                    <td>{{ $item->requester?->department?->name }}</td>
                    <td>{{ $item->approver?->name }}</td>
                    <td class="right nowrap">{{ $item->amount !== null ? format_rupiah($item->amount) : '—' }}</td>
                    <td><span class="status status-{{ $item->status }}">{{ $item->status()->shortLabel() }}</span></td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="center" style="padding: 18px; color: #829AB1;">Tidak ada data pengajuan pada periode dan filter yang dipilih.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        {{ $organization }} &nbsp;&middot;&nbsp; Laporan dihasilkan otomatis oleh SIAP Sistem Persetujuan Dokumen. Data bersifat internal dan hanya untuk keperluan administrasi organisasi.
    </div>
</body>
</html>

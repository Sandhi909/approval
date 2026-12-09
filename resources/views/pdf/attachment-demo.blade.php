<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dokumen Pendukung</title>
    <style>
        @page { margin: 40px 46px; }
        body { font-family: "DejaVu Sans", sans-serif; color: #243B53; font-size: 10px; line-height: 1.65; }
        .head { border-bottom: 2px solid #00236F; padding-bottom: 14px; margin-bottom: 25px; }
        .brand { color: #00236F; font-size: 15px; font-weight: bold; }
        .sub { color: #829AB1; font-size: 8px; letter-spacing: .8px; text-transform: uppercase; margin-top: 2px; }
        .doc-no { float: right; text-align: right; color: #627D98; font-size: 8px; margin-top: 4px; }
        h1 { font-size: 17px; color: #00236F; margin: 24px 0 4px; }
        .meta { color: #627D98; font-size: 9px; margin-bottom: 22px; }
        .label { color: #829AB1; text-transform: uppercase; font-size: 7.5px; letter-spacing: .8px; }
        .value { color: #243B53; font-size: 10px; margin-bottom: 10px; }
        .box { background: #F7F9FB; border: 1px solid #E1E8F0; border-radius: 5px; padding: 12px 14px; margin: 16px 0; }
        .sign { margin-top: 40px; width: 100%; }
        .sign td { vertical-align: bottom; }
        .sign-line { border-top: 1px solid #627D98; width: 190px; padding-top: 5px; color: #486581; font-size: 8.5px; }
        .small { color: #829AB1; font-size: 7.5px; }
    </style>
</head>
<body>
    <div class="head">
        <div class="doc-no">{{ $approval->request_number }}<br>{{ $approval->document_number ?: '' }}</div>
        <div class="brand">{{ org_name() }}</div>
        <div class="sub">Corporate Document Management</div>
    </div>

    <div class="label">Dokumen Pendukung Pengajuan</div>
    <h1>{{ $approval->title }}</h1>
    <div class="meta">{{ $approval->category?->name }} &nbsp;&middot;&nbsp; {{ $approval->document_date?->translatedFormat('d F Y') }}</div>

    <table style="width:100%;">
        <tr>
            <td style="width:50%;">
                <div class="label">Diajukan oleh</div>
                <div class="value">{{ $approval->requester?->name }}<br><span class="small">{{ $approval->requester?->position?->name }} &middot; {{ $approval->requester?->department?->name }}</span></div>
            </td>
            <td>
                <div class="label">Ditujukan kepada</div>
                <div class="value">{{ $approval->approver?->name }}<br><span class="small">{{ $approval->approver?->position?->name }}</span></div>
            </td>
        </tr>
    </table>

    <div class="box">
        <div class="label" style="margin-bottom:7px;">Ringkasan Pengajuan</div>
        {{ $approval->description }}
    </div>

    @if($approval->amount !== null)
        <div class="box">
            <div class="label" style="margin-bottom:4px;">Nilai yang diajukan</div>
            <div style="font-size: 18px; color:#00236F; font-weight:bold;">{{ $approval->amountFormatted() }}</div>
            <div class="small" style="margin-top:4px;">Nominal telah tercantum pada pengajuan dan menjadi bagian dari dokumen ini.</div>
        </div>
    @endif

    <div style="margin-top: 20px;">
        <div class="label">Catatan tambahan</div>
        <div class="value">{{ $approval->notes ?: 'Dokumen ini dilampirkan sebagai bahan pemeriksaan bagi pihak yang berwenang.' }}</div>
    </div>

    <div style="margin-top: 24px; color:#486581;">
        Demikian dokumen ini disampaikan untuk mendapatkan pemeriksaan dan persetujuan. Seluruh informasi yang tercantum
        merupakan data yang digunakan pada proses pengajuan elektronik di lingkungan {{ org_name() }}.
    </div>

    <table class="sign">
        <tr>
            <td>
                <div class="sign-line">{{ $approval->requester?->name }}<br><span class="small">Pemohon</span></div>
            </td>
            <td style="text-align:right;">
                <div style="display:inline-block; text-align:center;">
                    <div class="sign-line">{{ $approval->approver?->name }}<br><span class="small">Pihak yang dimintai persetujuan</span></div>
                </div>
            </td>
        </tr>
    </table>

    <div class="small" style="margin-top: 42px; border-top:1px solid #E1E8F0; padding-top:8px;">
        Dokumen demo dibuat otomatis untuk keperluan pengujian aplikasi SIAP. Tidak memerlukan tanda tangan basah.
    </div>
</body>
</html>

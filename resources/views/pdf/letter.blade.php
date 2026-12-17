<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Surat Pengantar {{ $letter->letter_number }}</title>
    <style>
        @page { margin: 2cm 2.5cm; }
        body { font-family: "Times New Roman", Times, serif; font-size: 12pt; line-height: 1.5; color: #000; }

        .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 18px; }
        .kop h1 { font-size: 14pt; margin: 0; text-transform: uppercase; }
        .kop h2 { font-size: 13pt; margin: 0; text-transform: uppercase; }
        .kop p  { font-size: 11pt; margin: 2px 0 0; }

        .title { text-align: center; margin-bottom: 16px; }
        .title h3 { font-size: 14pt; margin: 0; text-decoration: underline; letter-spacing: 1px; }
        .title p  { margin: 2px 0 0; }

        p.body { text-align: justify; margin: 0 0 10px; }
        p.indent { text-indent: 1.25cm; }

        table.data { margin: 4px 0 12px 1.25cm; }
        table.data td { vertical-align: top; padding: 1px 0; }

        table.sign { width: 100%; margin-top: 28px; }
        table.sign td { vertical-align: top; }
        .sign-space { height: 70px; }

        .footer { position: fixed; bottom: -1cm; left: 0; right: 0; text-align: center; font-size: 8pt; color: #555; }
    </style>
</head>
<body>
    <div class="kop">
        <h1>Rukun Tetangga {{ $rt['rt'] }} / Rukun Warga {{ $rt['rw'] }}</h1>
        <h2>Kelurahan {{ $rt['kelurahan'] }}</h2>
        <p>Kecamatan {{ $rt['kecamatan'] }}, {{ $rt['city'] }}</p>
    </div>

    <div class="title">
        <h3>SURAT PENGANTAR</h3>
        <p>Nomor: {{ $letter->letter_number }}</p>
    </div>

    <p class="body indent">
        Yang bertanda tangan di bawah ini, Ketua Rukun Tetangga (RT) {{ $rt['rt'] }} Rukun Warga (RW) {{ $rt['rw'] }},
        Kelurahan {{ $rt['kelurahan'] }}, Kecamatan {{ $rt['kecamatan'] }}, {{ $rt['city'] }}, menerangkan bahwa:
    </p>

    <table class="data">
        <tr>
            <td width="110">Nama</td>
            <td width="12">:</td>
            <td><strong>{{ $resident->name }}</strong></td>
        </tr>
        <tr>
            <td>NIK</td>
            <td>:</td>
            <td>{{ $resident->nik }}</td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>:</td>
            <td>{{ $resident->address }}</td>
        </tr>
    </table>

    <p class="body indent">
        Orang tersebut di atas adalah benar warga RT {{ $rt['rt'] }} / RW {{ $rt['rw'] }} yang berdomisili pada alamat tersebut,
        dan bermaksud mengurus <strong>{{ $letter->letter_type->subject() }}</strong>
        dengan keperluan: {{ $letter->purpose }}.
    </p>

    <p class="body indent">
        Demikian surat pengantar ini dibuat dengan sebenarnya agar dapat dipergunakan sebagaimana mestinya.
    </p>

    <table class="sign">
        <tr>
            <td width="50%"></td>
            <td width="50%" align="center">
                {{ $rt['city'] }}, {{ $letter->processed_at->translatedFormat('j F Y') }}<br>
                Ketua RT {{ $rt['rt'] }} / RW {{ $rt['rw'] }}
                <div class="sign-space"></div>
                <strong><u>{{ $signer }}</u></strong>
            </td>
        </tr>
    </table>

    <div class="footer">
        Dokumen ini diterbitkan melalui SIRA (Sistem Informasi &amp; Pelaporan RT/RW) &mdash; No. {{ $letter->letter_number }}
    </div>
</body>
</html>
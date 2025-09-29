<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Undangan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 14px; }
        .header { text-align: center; font-weight: bold; }
        .content { margin-top: 20px; }
    </style>
</head>
<body>
    <p>Nomor: 001/UND/IX/2025</p>

    <p>Kepada Yth,</p>
    <p>{{ $penerima->nama }}</p>
    <p>{{ $penerima->jabatan }}</p>
    <p>di {{ $penerima->alamat }}</p>

    <div class="content">
        <p>Dengan hormat,</p>
        <p>
            Sehubungan dengan jabatan Anda sebagai <b>{{ $penerima->jabatan }}</b>, 
            kami mengundang Anda untuk hadir pada rapat koordinasi yang akan dilaksanakan pada:
        </p>
        <p>
            Hari/Tanggal : Senin, 15 September 2025 <br>
            Pukul        : 09.00 WIB <br>
            Tempat       : Ruang Rapat Utama
        </p>
        <p>
            Demikian surat ini kami sampaikan. Atas perhatian dan kerja samanya, kami ucapkan terima kasih.
        </p>
    </div>

    <br><br>
    <p>Hormat kami,</p>
    <p>Panitia</p>
</body>
</html>

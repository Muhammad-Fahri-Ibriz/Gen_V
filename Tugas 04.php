<?php
// ======================================
// TUGAS 04 PHP - GET DAN POST
// FORM MAHASANTRI
// ======================================

function aman($data) {
    return htmlspecialchars(
        (string)$data,
        ENT_QUOTES,
        'UTF-8'
    );
}

// ======================================
// PROSES FORM PENDAFTARAN (GET)
// ======================================

$errorsGet = [];

$nama = trim($_GET['nama'] ?? '');
$nim = trim($_GET['nim'] ?? '');
$jenisKelamin = $_GET['jenis_kelamin'] ?? '';
$programStudi = $_GET['program_studi'] ?? '';
$hobi = $_GET['hobi'] ?? [];
$alamat = trim($_GET['alamat'] ?? '');

if (!is_array($hobi)) {
    $hobi = [];
}

$prosesGet = (
    $_SERVER['REQUEST_METHOD'] === 'GET'
    && isset($_GET['submit_get'])
);

if ($prosesGet) {

    if ($nama === '') {
        $errorsGet[] = 'Nama lengkap wajib diisi.';
    }

    if ($nim === '') {
        $errorsGet[] = 'NIM wajib diisi.';
    }

    if (!in_array(
        $jenisKelamin,
        ['Laki-laki', 'Perempuan'],
        true
    )) {
        $errorsGet[] = 'Pilih jenis kelamin.';
    }

    if ($programStudi === '') {
        $errorsGet[] = 'Pilih program studi.';
    }

    if ($alamat === '') {
        $errorsGet[] = 'Alamat wajib diisi.';
    }
}

// ======================================
// PROSES FORM PENILAIAN (POST)
// ======================================

$errorsPost = [];

$username = '';
$password = '';
$mataKuliah = '';
$nilaiInput = '';

$prosesPost = (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['submit_post'])
);

if ($prosesPost) {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $mataKuliah = $_POST['mata_kuliah'] ?? '';
    $nilaiInput = $_POST['nilai'] ?? '';

    if ($username === '') {
        $errorsPost[] = 'Username wajib diisi.';
    }

    if ($password === '') {
        $errorsPost[] = 'Password wajib diisi.';
    }

    if ($mataKuliah === '') {
        $errorsPost[] = 'Pilih mata kuliah.';
    }

    if (
        $nilaiInput === ''
        || filter_var(
            $nilaiInput,
            FILTER_VALIDATE_INT
        ) === false
        || (int)$nilaiInput < 0
        || (int)$nilaiInput > 100
    ) {
        $errorsPost[] = 'Nilai harus antara 0 sampai 100.';
    }
}

// ======================================
// MENENTUKAN PREDIKAT NILAI
// ======================================

$nilai = null;
$predikat = '';
$keterangan = '';

if ($prosesPost && !$errorsPost) {

    $nilai = (int)$nilaiInput;

    if ($nilai >= 85) {
        $predikat = 'A';
        $keterangan = 'Sangat Baik';

    } elseif ($nilai >= 75) {
        $predikat = 'B';
        $keterangan = 'Baik';

    } elseif ($nilai >= 65) {
        $predikat = 'C';
        $keterangan = 'Cukup';

    } elseif ($nilai >= 50) {
        $predikat = 'D';
        $keterangan = 'Kurang';

    } else {
        $predikat = 'E';
        $keterangan = 'Sangat Kurang';
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Tugas 04 PHP - GET & POST</title>

    <style>

    /* =================================
       DESAIN DASAR
    ================================= */

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: Arial, sans-serif;
        background: #f4f7fc;
        color: #17213b;
    }

    /* =================================
       NAVBAR
    ================================= */

    .navbar {
        background: #101b3b;
        color: white;
        padding: 22px 7%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .navbar h2 {
        font-size: 21px;
    }

    .navbar span {
        color: #31c5dc;
    }

    .navbar a {
        color: white;
        text-decoration: none;
        margin-left: 15px;
        font-size: 13px;
    }

    .navbar a:hover {
        color: #31c5dc;
    }

    /* =================================
       HEADER
    ================================= */

    .header {
        text-align: center;
        padding: 55px 20px 30px;
    }

    .header h1 {
        color: #101b3b;
        font-size: 32px;
        margin-bottom: 12px;
    }

    .header h1 span {
        color: #2457d6;
    }

    .header p {
        color: #68738b;
        line-height: 1.7;
        font-size: 14px;
    }

    /* =================================
       CONTAINER
    ================================= */

    .container {
        width: 90%;
        max-width: 850px;
        margin: 25px auto 60px;
    }

    .section-title {
        margin-bottom: 18px;
        color: #101b3b;
        font-size: 23px;
    }

    .panel {
        background: white;
        padding: 30px;
        margin-bottom: 35px;
        border-radius: 15px;
        border: 1px solid #e3e9f3;
        box-shadow: 0 10px 30px #14254b0b;
    }

    /* =================================
       FORM
    ================================= */

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .field {
        margin-bottom: 18px;
    }

    .field.full {
        grid-column: 1 / -1;
    }

    label,
    legend {
        display: block;
        margin-bottom: 9px;
        font-weight: bold;
        font-size: 13px;
    }

    input[type="text"],
    input[type="password"],
    input[type="number"],
    select,
    textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #dce3ef;
        border-radius: 8px;
        outline: none;
        font-size: 13px;
        font-family: inherit;
        background: #fbfcff;
    }

    input:focus,
    select:focus,
    textarea:focus {
        border-color: #2457d6;
    }

    textarea {
        resize: vertical;
    }

    fieldset {
        border: none;
    }

    .choice {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-right: 18px;
        margin-bottom: 10px;
        font-weight: normal;
    }

    .choice input {
        accent-color: #2457d6;
    }

    /* =================================
       BUTTON
    ================================= */

    .buttons {
        margin-top: 20px;
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    button {
        padding: 12px 20px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: bold;
        font-size: 12px;
    }

    .btn-primary {
        background: #2457d6;
        color: white;
    }

    .btn-reset {
        background: #e9edf5;
        color: #17213b;
    }

    button:hover {
        opacity: 0.85;
    }

    /* =================================
       HASIL DATA
    ================================= */

    .result {
        margin-top: 25px;
        padding: 25px;
        border-radius: 12px;
        background: #f0f7ff;
        border-left: 5px solid #2457d6;
    }

    .result h3 {
        color: #101b3b;
        margin-bottom: 20px;
    }

    .result-item {
        padding: 12px;
        margin-bottom: 10px;
        border-radius: 7px;
        background: white;
    }

    .result-item small {
        display: block;
        color: #68738b;
        margin-bottom: 5px;
    }

    .result-item strong {
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    .error {
        background: #fff0f0;
        border-left-color: #d93636;
    }

    .error li {
        margin: 8px 0 0 20px;
        color: #a52d2d;
        font-size: 13px;
    }

    .grade {
        color: #2457d6;
        font-size: 20px !important;
    }

    /* =================================
       FOOTER
    ================================= */

    footer {
        text-align: center;
        padding: 25px;
        background: #101b3b;
        color: #dce5ff;
        font-size: 12px;
    }

    /* =================================
       RESPONSIVE
    ================================= */

    @media (max-width: 600px) {

        .navbar {
            flex-direction: column;
            text-align: center;
        }

        .navbar a {
            margin: 5px;
        }

        .header h1 {
            font-size: 25px;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .field.full {
            grid-column: auto;
        }

        .panel {
            padding: 20px;
        }

    }

    </style>

</head>

<body>

<!-- =================================
     NAVBAR
================================= -->

<header class="navbar">

    <h2>TUGAS 04 <span>PHP</span></h2>

    <nav>
        <a href="#pendaftaran">Pendaftaran GET</a>
        <a href="#penilaian">Penilaian POST</a>
    </nav>

</header>

<!-- =================================
     HEADER
================================= -->

<section class="header">

    <h1>
        Form Pendaftaran &<br>
        <span>Penilaian Mahasantri</span>
    </h1>

    <p>
        Implementasi metode GET dan POST
        menggunakan PHP Native.
    </p>

</section>

<div class="container">

<!-- =================================
     FORM PENDAFTARAN GET
================================= -->

<section id="pendaftaran">

    <h2 class="section-title">
        01. Form Pendaftaran Mahasantri
    </h2>

    <div class="panel">

        <form method="GET" action="#pendaftaran">

            <div class="form-grid">

                <div class="field">

                    <label>Nama Lengkap</label>

                    <input
                        type="text"
                        name="nama"
                        placeholder="Masukkan nama lengkap"
                        value="<?= aman($nama) ?>"
                        required
                    >

                </div>

                <div class="field">

                    <label>NIM</label>

                    <input
                        type="text"
                        name="nim"
                        placeholder="Masukkan NIM"
                        value="<?= aman($nim) ?>"
                        required
                    >

                </div>

                <fieldset class="field">

                    <legend>Jenis Kelamin</legend>

                    <label class="choice">

                        <input
                            type="radio"
                            name="jenis_kelamin"
                            value="Laki-laki"
                            <?= $jenisKelamin === 'Laki-laki'
                                ? 'checked' : '' ?>
                            required
                        >

                        Laki-laki

                    </label>

                    <label class="choice">

                        <input
                            type="radio"
                            name="jenis_kelamin"
                            value="Perempuan"
                            <?= $jenisKelamin === 'Perempuan'
                                ? 'checked' : '' ?>
                        >

                        Perempuan

                    </label>

                </fieldset>

                <div class="field">

                    <label>Program Studi</label>

                    <select name="program_studi" required>

                        <option value="">
                            -- Pilih Program Studi --
                        </option>

                        <?php
                        $prodiList = [
                            'Pengembangan Perangkat Lunak',
                            'Teknik Informatika',
                            'Sistem Informasi',
                            'Bisnis Digital'
                        ];

                        foreach ($prodiList as $prodi):
                        ?>

                            <option
                                value="<?= aman($prodi) ?>"
                                <?= $programStudi === $prodi
                                    ? 'selected' : '' ?>
                            >
                                <?= aman($prodi) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <fieldset class="field full">

                    <legend>Hobi</legend>

                    <?php
                    $daftarHobi = [
                        'Membaca',
                        'Olahraga',
                        'Coding',
                        'Desain',
                        'Bermain Musik'
                    ];

                    foreach ($daftarHobi as $item):
                    ?>

                        <label class="choice">

                            <input
                                type="checkbox"
                                name="hobi[]"
                                value="<?= aman($item) ?>"
                                <?= in_array(
                                    $item,
                                    $hobi,
                                    true
                                ) ? 'checked' : '' ?>
                            >

                            <?= aman($item) ?>

                        </label>

                    <?php endforeach; ?>

                </fieldset>

                <div class="field full">

                    <label>Alamat</label>

                    <textarea
                        name="alamat"
                        rows="4"
                        placeholder="Masukkan alamat lengkap"
                        required
                    ><?= aman($alamat) ?></textarea>

                </div>

            </div>

            <div class="buttons">

                <button
                    type="submit"
                    name="submit_get"
                    value="1"
                    class="btn-primary"
                >
                    Kirim Pendaftaran
                </button>

                <button
                    type="reset"
                    class="btn-reset"
                >
                    Reset
                </button>

            </div>

        </form>

        <!-- HASIL GET -->

        <?php if ($prosesGet && $errorsGet): ?>

            <div class="result error">

                <h3>Data Belum Lengkap</h3>

                <ul>
                    <?php foreach ($errorsGet as $error): ?>

                        <li><?= aman($error) ?></li>

                    <?php endforeach; ?>
                </ul>

            </div>

        <?php elseif ($prosesGet): ?>

            <div class="result">

                <h3>Hasil Pendaftaran Mahasantri</h3>

                <div class="result-item">
                    <small>Nama Lengkap</small>
                    <strong><?= aman($nama) ?></strong>
                </div>

                <div class="result-item">
                    <small>NIM</small>
                    <strong><?= aman($nim) ?></strong>
                </div>

                <div class="result-item">
                    <small>Jenis Kelamin</small>
                    <strong><?= aman($jenisKelamin) ?></strong>
                </div>

                <div class="result-item">
                    <small>Program Studi</small>
                    <strong><?= aman($programStudi) ?></strong>
                </div>

                <div class="result-item">
                    <small>Hobi</small>

                    <strong>
                        <?= $hobi
                            ? aman(implode(', ', $hobi))
                            : 'Belum diisi' ?>
                    </strong>
                </div>

                <div class="result-item">
                    <small>Alamat</small>
                    <strong><?= nl2br(aman($alamat)) ?></strong>
                </div>

            </div>

        <?php endif; ?>

    </div>

</section>

<!-- =================================
     FORM PENILAIAN POST
================================= -->

<section id="penilaian">

    <h2 class="section-title">
        02. Form Penilaian Mahasantri
    </h2>

    <div class="panel">

        <form method="POST" action="#penilaian">

            <div class="form-grid">

                <div class="field">

                    <label>Username</label>

                    <input
                        type="text"
                        name="username"
                        placeholder="Masukkan username"
                        value="<?= aman($username) ?>"
                        required
                    >

                </div>

                <div class="field">

                    <label>Password</label>

                    <input
                        type="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                    >

                </div>

                <div class="field">

                    <label>Mata Kuliah</label>

                    <select name="mata_kuliah" required>

                        <option value="">
                            -- Pilih Mata Kuliah --
                        </option>

                        <?php
                        $mataKuliahList = [
                            'Pemrograman PHP',
                            'Database SQL',
                            'UI/UX Design',
                            'Pemrograman JavaScript',
                            'Rekayasa Perangkat Lunak'
                        ];

                        foreach ($mataKuliahList as $mk):
                        ?>

                            <option
                                value="<?= aman($mk) ?>"
                                <?= $mataKuliah === $mk
                                    ? 'selected' : '' ?>
                            >
                                <?= aman($mk) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div class="field">

                    <label>Nilai (0–100)</label>

                    <input
                        type="number"
                        name="nilai"
                        min="0"
                        max="100"
                        step="1"
                        placeholder="Contoh: 85"
                        value="<?= aman($nilaiInput) ?>"
                        required
                    >

                </div>

            </div>

            <div class="buttons">

                <button
                    type="submit"
                    name="submit_post"
                    value="1"
                    class="btn-primary"
                >
                    Tampilkan Hasil Penilaian
                </button>

                <button
                    type="reset"
                    class="btn-reset"
                >
                    Reset
                </button>

            </div>

        </form>

        <!-- HASIL POST -->

        <?php if ($prosesPost && $errorsPost): ?>

            <div class="result error">

                <h3>Data Belum Lengkap</h3>

                <ul>
                    <?php foreach ($errorsPost as $error): ?>

                        <li><?= aman($error) ?></li>

                    <?php endforeach; ?>
                </ul>

            </div>

        <?php elseif ($prosesPost): ?>

            <div class="result">

                <h3>Hasil Penilaian Mahasantri</h3>

                <div class="result-item">
                    <small>Username</small>
                    <strong><?= aman($username) ?></strong>
                </div>

                <div class="result-item">
                    <small>Mata Kuliah</small>
                    <strong><?= aman($mataKuliah) ?></strong>
                </div>

                <div class="result-item">
                    <small>Nilai</small>
                    <strong><?= aman($nilai) ?></strong>
                </div>

                <div class="result-item">
                    <small>Predikat</small>

                    <strong class="grade">
                        <?= aman($predikat) ?>
                        - <?= aman($keterangan) ?>
                    </strong>
                </div>

                <p style="margin-top:15px;font-size:12px;color:#68738b;">
                    Password tidak ditampilkan demi menjaga privasi.
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>

</div>

<!-- =================================
     FOOTER
================================= -->

<footer>

    <p>
        © 2026 Tugas 04 PHP |
        Form Pendaftaran & Penilaian Mahasantri
    </p>

</footer>

</body>
</html>

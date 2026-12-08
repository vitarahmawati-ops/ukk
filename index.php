
<?php
session_start();
if (!isset($_SESSION['siswa'])) $_SESSION['siswa'] = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $nilai = [
        (int)($_POST['matematika'] ?? -1),
        (int)($_POST['bahasa'] ?? -1),
        (int)($_POST['ipa'] ?? -1)
    ];

    if ($nama != '' && min($nilai) >= 0 && max($nilai) <= 100) {
        $_SESSION['siswa'][] = [
            'nama' => $nama,
            'matematika' => $nilai[0],
            'bahasa' => $nilai[1],
            'ipa' => $nilai[2]
        ];
    }

    header("Location: index.php");
    exit;
}

$detail = isset($_GET['detail']) ? ($_SESSION['siswa'][(int)$_GET['detail']] ?? null) : null;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Aplikasi Pengolahan Nilai Ujian</title>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: white;
    color: black;
}

header {
    text-align: center;
    padding: 10px;
    border-bottom: 5px double black;
}

.profil {
    width: 50px;
    height: 50px;
    object-fit: contain;
}

header h1 {
    font-size: 16px;
    margin: 5px 0 0;
}

header p {
    font-size: 12px;
    margin: 2px;
}

main {
    width: 90%;
    margin: 20px auto;
}

form {
    width: 240px;
    margin: 20px auto;
}

label {
    display: block;
    font-size: 12px;
    margin-bottom: 3px;
}

input {
    width: 100%;
    padding: 3px;
    margin-bottom: 8px;
    box-sizing: border-box;
}

button {
    padding: 5px 12px;
    background: #4CAF50;
    color: white;
    border: none;
    cursor: pointer;
}

button:hover {
    background: #45a049;
}

h2 {
    font-size: 16px;
    margin-top: 15px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
    font-size: 12px;
}

th, td {
    border: 1px solid #ddd;
    padding: 5px;
    text-align: left;
}

th {
    background: #f1f1f1;
}

a {
    color: blue;
}

.lulus {
    color: green;
}

.tidak-lulus {
    color: red;
}

/* Card Rekap */
.rekap {
    display: flex;
    gap: 15px;
    margin: 20px 0;
    flex-wrap: wrap;
}

.card {
    border: 1px solid #ddd;
    padding: 12px;
    flex: 1;
    min-width: 120px;
    text-align: center;
}

.card h3 {
    font-size: 13px;
    margin: 0 0 8px;
}

.card p {
    font-size: 20px;
    font-weight: bold;
    margin: 0;
}

@media (max-width: 700px) {
    main {
        width: 95%;
        overflow-x: auto;
    }

    table {
        min-width: 650px;
    }
}
</style>
</head>

<body>

<header>
    <img src="pp.png" alt="Logo Sekolah" class="profil">
    <h1>Aplikasi Pengolahan Nilai Ujian</h1>
    <b>SMK Negeri Tengaran</b>
    <p>Jl. Darul Islam Desa Karangduren Kec. Tengaran Kab. Semarang</p>
</header>

<main>

<?php if ($detail !== null): ?>

    <h2>Detail Nilai Siswa</h2>

    <?php
    $nilai = [
        $detail['matematika'],
        $detail['bahasa'],
        $detail['ipa']
    ];

    $total = array_sum($nilai);
    $rata = $total / 3;
    ?>

    <table>
        <tr>
            <th>Nama</th>
            <th>Matematika</th>
            <th>Bahasa</th>
            <th>IPA</th>
            <th>Rata-rata</th>
            <th>Keterangan</th>
        </tr>

        <tr>
            <td><?= htmlspecialchars($detail['nama']) ?></td>
            <td><?= $nilai[0] ?></td>
            <td><?= $nilai[1] ?></td>
            <td><?= $nilai[2] ?></td>
            <td><?= number_format($rata, 2) ?></td>
            <td>
                <?php if ($rata >= 70): ?>
                    <span class="lulus">Lulus</span>
                <?php else: ?>
                    <span class="tidak-lulus">Tidak Lulus</span>
                <?php endif; ?>
            </td>
        </tr>
    </table>

    <br>
    <a href="index.php">Kembali</a>

<?php else: ?>

    <form method="POST">
        <label>Nama Siswa:</label>
        <input type="text" name="nama" required>

        <label>Nilai Matematika:</label>
        <input type="number" name="matematika" min="0" max="100" required>

        <label>Nilai Bahasa:</label>
        <input type="number" name="bahasa" min="0" max="100" required>

        <label>Nilai IPA:</label>
        <input type="number" name="ipa" min="0" max="100" required>

        <button type="submit">Tambah Data</button>
    </form>

    <?php
    $semuaNilai = [];

    foreach ($_SESSION['siswa'] as $s) {
        $semuaNilai[] = $s['matematika'];
        $semuaNilai[] = $s['bahasa'];
        $semuaNilai[] = $s['ipa'];
    }

    $jumlahSiswa = count($_SESSION['siswa']);
    $tertinggi = !empty($semuaNilai) ? max($semuaNilai) : 0;
    $terendah = !empty($semuaNilai) ? min($semuaNilai) : 0;
    ?>

    <div class="rekap">

        <div class="card">
            <h3>Nilai Tertinggi</h3>
            <p><?= $tertinggi ?></p>
        </div>

        <div class="card">
            <h3>Nilai Terendah</h3>
            <p><?= $terendah ?></p>
        </div>

        <div class="card">
            <h3>Jumlah Data Siswa</h3>
            <p><?= $jumlahSiswa ?></p>
        </div>

    </div>

    <h2>Daftar Nilai Siswa</h2>

    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Matematika</th>
            <th>Bahasa</th>
            <th>IPA</th>
            <th>Rata-rata</th>
            <th>Keterangan</th>
            <th>Detail</th>
        </tr>

        <?php if (empty($_SESSION['siswa'])): ?>

            <tr>
                <td colspan="8">Belum ada data siswa</td>
            </tr>

        <?php else: ?>

            <?php foreach ($_SESSION['siswa'] as $i => $s): ?>

                <?php
                $nilai = [
                    $s['matematika'],
                    $s['bahasa'],
                    $s['ipa']
                ];

                $total = array_sum($nilai);
                $rata = $total / 3;
                ?>

                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($s['nama']) ?></td>
                    <td><?= $nilai[0] ?></td>
                    <td><?= $nilai[1] ?></td>
                    <td><?= $nilai[2] ?></td>
                    <td><?= number_format($rata, 2) ?></td>

                    <td>
                        <?php if ($rata >= 70): ?>
                            <span class="lulus">Lulus</span>
                        <?php else: ?>
                            <span class="tidak-lulus">Tidak Lulus</span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <a href="?detail=<?= $i ?>">Detail</a>
                    </td>
                </tr>

            <?php endforeach; ?>

        <?php endif; ?>
    </table>

<?php endif; ?>

</main>
</body>
</html>

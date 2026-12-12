<?php

require_once __DIR__ . '/Koneksi.php';

// Mengambil data pendaftar
$sql = "SELECT * FROM calon_siswa ORDER BY id DESC";
$query = mysqli_query($db, $sql);

if (!$query) {
    die("Query gagal: " . mysqli_error($db));
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Siswa Baru</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f5f6f8;
            color: #333;
            padding: 40px 20px;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        header {
            text-align: center;
            margin-bottom: 30px;
        }

        header h2 {
            font-size: 28px;
            color: #222;
            margin-bottom: 8px;
        }

        header p {
            color: #888;
            font-size: 14px;
        }

        .card {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
            margin-bottom: 25px;
            border: 1px solid #eee;
        }

        .card h3 {
            margin-bottom: 25px;
            font-size: 19px;
            color: #333;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #444;
        }

        input[type="text"],
        textarea,
        select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 14px;
            font-family: inherit;
            outline: none;
            background: #fff;
            transition: 0.2s;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: #4f80e1;
            box-shadow: 0 0 0 3px rgba(79,128,225,0.1);
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        .radio-group {
            display: flex;
            gap: 25px;
            align-items: center;
        }

        .radio-group label {
            font-weight: normal;
            display: flex;
            align-items: center;
            gap: 7px;
            margin: 0;
        }

        input[type="radio"] {
            accent-color: #4f80e1;
        }

        .btn {
            background: #333;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 7px;
            font-size: 14px;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn:hover {
            background: #555;
            transform: translateY(-1px);
        }

        .alert {
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .success {
            background: #eaf8ef;
            color: #23834a;
            border: 1px solid #c9ebd3;
        }

        .failed {
            background: #fff0f0;
            color: #cf3e3e;
            border: 1px solid #f3cccc;
        }

        /* Tabel */
        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            white-space: nowrap;
        }

        th {
            background: #f7f8fa;
            color: #555;
            font-weight: 600;
            text-align: left;
            padding: 14px 12px;
            border-bottom: 1px solid #eee;
        }

        td {
            padding: 14px 12px;
            border-bottom: 1px solid #eee;
            color: #666;
        }

        tbody tr:hover {
            background: #fafbfc;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #aaa;
        }

        footer {
            text-align: center;
            color: #aaa;
            font-size: 12px;
            margin-top: 30px;
        }

        @media (max-width: 600px) {
            body {
                padding: 25px 12px;
            }

            .card {
                padding: 20px;
            }

            header h2 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <header>
        <h2>Pendaftaran Siswa Baru</h2>
        <p>Silakan lengkapi formulir pendaftaran di bawah ini.</p>
    </header>

    <?php
    if (isset($_GET['status'])) {
        if ($_GET['status'] == 'sukses') {
            echo '<div class="alert success">Pendaftaran berhasil disimpan!</div>';
        } elseif ($_GET['status'] == 'gagal') {
            echo '<div class="alert failed">Pendaftaran gagal. Silakan coba lagi.</div>';
        }
    }
    ?>

    <!-- Formulir -->
    <div class="card">

        <h3>Formulir Pendaftaran</h3>

        <form action="Proses-pendaftaran-2.php" method="POST">

            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama"
                       placeholder="Masukkan nama lengkap" required>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat"
                          placeholder="Masukkan alamat lengkap" required></textarea>
            </div>

            <div class="form-group">
                <label>Jenis Kelamin</label>

                <div class="radio-group">
                    <label>
                        <input type="radio" name="jenis_kelamin"
                               value="laki-laki" required>
                        Laki-laki
                    </label>

                    <label>
                        <input type="radio" name="jenis_kelamin"
                               value="perempuan">
                        Perempuan
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label for="agama">Agama</label>
                <select id="agama" name="agama" required>
                    <option value="">-- Pilih Agama --</option>
                    <option value="Islam">Islam</option>
                    <option value="Kristen">Kristen</option>
                    <option value="Hindu">Hindu</option>
                    <option value="Budha">Budha</option>
                    <option value="Atheis">Atheis</option>
                </select>
            </div>

            <div class="form-group">
                <label for="sekolah_asal">Sekolah Asal</label>
                <input type="text" id="sekolah_asal"
                       name="sekolah_asal"
                       placeholder="Masukkan nama sekolah asal" required>
            </div>

            <button type="submit" name="daftar" class="btn">
                Daftar Sekarang
            </button>

        </form>

    </div>

    <!-- Tabel Data -->
    <div class="card">

        <h3>Data Pendaftar</h3>

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Jenis Kelamin</th>
                        <th>Agama</th>
                        <th>Sekolah Asal</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    $no = 1;

                    if (mysqli_num_rows($query) > 0) {

                        while ($siswa = mysqli_fetch_assoc($query)) {
                    ?>

                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($siswa['nama']); ?></td>
                        <td><?php echo htmlspecialchars($siswa['alamat']); ?></td>
                        <td><?php echo htmlspecialchars($siswa['jenis_kelamin']); ?></td>
                        <td><?php echo htmlspecialchars($siswa['agama']); ?></td>
                        <td><?php echo htmlspecialchars($siswa['sekolah_asal']); ?></td>
                    </tr>

                    <?php
                        }

                    } else {
                    ?>

                    <tr>
                        <td colspan="6" class="empty">
                            Belum ada data pendaftar.
                        </td>
                    </tr>

                    <?php } ?>

                </tbody>
            </table>

        </div>

    </div>

    <footer>
        &copy; 2026 Pendaftaran Siswa Baru
    </footer>

</div>

</body>
</html>

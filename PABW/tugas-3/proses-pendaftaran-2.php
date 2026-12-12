<?php

require_once __DIR__ . '/Koneksi.php';

// Memastikan tombol daftar sudah ditekan
if ($_SERVER["REQUEST_METHOD"] == "POST" &&
    isset($_POST['daftar'])) {

    // Mengambil dan membersihkan data formulir
    $nama = trim($_POST['nama'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $jk = $_POST['jenis_kelamin'] ?? '';
    $agama = $_POST['agama'] ?? '';
    $sekolah = trim($_POST['sekolah_asal'] ?? '');

    // Validasi data
    if (
        $nama == '' ||
        $alamat == '' ||
        $jk == '' ||
        $agama == '' ||
        $sekolah == ''
    ) {
        die("Error: Semua kolom wajib diisi.");
    }

    // Validasi pilihan jenis kelamin
    if (!in_array($jk, ['laki-laki', 'perempuan'], true)) {
        die("Error: Jenis kelamin tidak valid.");
    }

    // Validasi pilihan agama
    if (!in_array($agama, [
        'Islam', 'Kristen', 'Hindu', 'Budha', 'Atheis'
    ], true)) {
        die("Error: Agama tidak valid.");
    }

    // Membuat query menggunakan prepared statement
    $sql = "INSERT INTO calon_siswa
            (nama, alamat, jenis_kelamin, agama, sekolah_asal)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($db, $sql);

    if (!$stmt) {
        die("Error menyiapkan query: " . mysqli_error($db));
    }

    // Mengikat parameter untuk mencegah SQL Injection
    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $nama,
        $alamat,
        $jk,
        $agama,
        $sekolah
    );

    // Menjalankan query
    if (mysqli_stmt_execute($stmt)) {

        // Jika berhasil
        header("Location: Form-daftar.php?status=sukses");
        exit();

    } else {

        // Jika gagal
        error_log(mysqli_stmt_error($stmt));
        header("Location: Form-daftar.php?status=gagal");
        exit();
    }

    mysqli_stmt_close($stmt);

} else {

    // Jika halaman diakses tanpa mengirim formulir
    die("Akses dilarang...");
}

?>
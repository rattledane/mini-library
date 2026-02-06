<?php
session_start(); // WAJIB: Tambahkan ini di paling atas untuk mengirim notifikasi
include 'koneksi.php';

if (isset($_POST['id_buku']) && isset($_POST['nama_peminjam'])) {
    $id_buku = $_POST['id_buku'];
    $nama_peminjam = mysqli_real_escape_string($conn, $_POST['nama_peminjam']);
    $tgl = date('Y-m-d');

    // 1. Logika Cek/Tambah Anggota (Sudah Bagus)
    $cek_anggota = mysqli_query($conn, "SELECT id_anggota FROM anggota WHERE nama_lengkap = '$nama_peminjam' LIMIT 1");
    
    if (mysqli_num_rows($cek_anggota) > 0) {
        $row_anggota = mysqli_fetch_assoc($cek_anggota);
        $id_anggota = $row_anggota['id_anggota'];
    } else {
        $insert_anggota = mysqli_query($conn, "INSERT INTO anggota (nama_lengkap) VALUES ('$nama_peminjam')");
        $id_anggota = mysqli_insert_id($conn);
    }

    // 2. Masukkan data ke tabel peminjaman
    $sql_pinjam = "INSERT INTO peminjaman (id_anggota, id_buku, tgl_pinjam, status) 
                   VALUES ('$id_anggota', '$id_buku', '$tgl', 'dipinjam')";

    if (mysqli_query($conn, $sql_pinjam)) {
        // GANTI ALERT JADUL DENGAN SESSION
        $_SESSION['icon'] = "success";
        $_SESSION['msg'] = "Berhasil meminjam buku! Selamat membaca, $nama_peminjam.";
        header("Location: index.php");
    } else {
        $_SESSION['icon'] = "error";
        $_SESSION['msg'] = "Gagal memproses peminjaman: " . mysqli_error($conn);
        header("Location: index.php");
    }
} else {
    header("Location: index.php");
}
exit; // Selalu gunakan exit setelah header redirect
?>
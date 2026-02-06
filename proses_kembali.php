<?php
session_start(); // Wajib ada untuk notifikasi
include 'koneksi.php';

$id_pinjam = $_GET['id'];

// 1. Ambil ID Buku untuk update stok
$cek_buku = mysqli_query($conn, "SELECT id_buku FROM peminjaman WHERE id_pinjam='$id_pinjam'");
$data = mysqli_fetch_assoc($cek_buku);
$id_buku = $data['id_buku'];

// 2. Update status peminjaman
$update_status = mysqli_query($conn, "UPDATE peminjaman SET status='kembali' WHERE id_pinjam='$id_pinjam'");

// 3. Update stok buku (+1)
mysqli_query($conn, "UPDATE buku SET stok = stok + 1 WHERE id_buku='$id_buku'");

// 4. Set notifikasi untuk SweetAlert di admin.php
if($update_status) {
    $_SESSION['icon'] = "success";
    $_SESSION['msg'] = "Buku telah berhasil dikembalikan ke rak!";
}

header("Location: admin.php");
exit;
?>
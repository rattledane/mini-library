<?php
session_start();
include 'koneksi.php';

$aksi = isset($_POST['aksi']) ? $_POST['aksi'] : (isset($_GET['aksi']) ? $_GET['aksi'] : '');

// --- 1. LOGIN ---
if ($aksi == 'login') {
    $pass = $_POST['password'];
    if ($pass == 'bukuku123') {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['icon'] = "success";
        $_SESSION['msg'] = "Selamat Datang Admin!";
        header("Location: admin.php");
    } else {
        echo "<script>alert('Password Salah!'); window.location='login.php';</script>";
    }
    exit;
}

// --- 2. LOGOUT ---
elseif ($aksi == 'logout') {
    session_destroy();
    header("Location: index.php");
    exit;
}

// PROTEKSI: Cek login untuk aksi CRUD di bawah
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

// --- 3. TAMBAH BUKU ---
if ($aksi == 'tambah') {
    $judul    = mysqli_real_escape_string($conn, $_POST['judul']);
    $stok     = mysqli_real_escape_string($conn, $_POST['stok']);
    $cover    = "https://picsum.photos/seed/" . rand(1, 999) . "/400/600";

    // Logika Genre/Kategori Baru
    $id_kategori = $_POST['id_kategori'];
    if ($id_kategori == 'other') {
        $nama_kat = mysqli_real_escape_string($conn, $_POST['kategori_baru']);
        mysqli_query($conn, "INSERT INTO kategori (nama_kategori) VALUES ('$nama_kat')");
        $id_kategori = mysqli_insert_id($conn);
    }

    // Logika Penulis Baru
    $id_penulis = $_POST['id_penulis'];
    if ($id_penulis == 'other') {
        $nama_pen = mysqli_real_escape_string($conn, $_POST['penulis_baru']);
        mysqli_query($conn, "INSERT INTO penulis (nama_penulis) VALUES ('$nama_pen')");
        $id_penulis = mysqli_insert_id($conn);
    }

    $query = "INSERT INTO buku (judul, stok, id_kategori, id_penulis, cover) 
              VALUES ('$judul', '$stok', '$id_kategori', '$id_penulis', '$cover')";
    
    if(mysqli_query($conn, $query)) {
        $_SESSION['icon'] = "success";
        $_SESSION['msg'] = "Buku Baru Berhasil Ditambahkan!";
    }
    header("Location: admin.php");
    exit;
}

// --- 4. EDIT BUKU ---
elseif ($aksi == 'edit') {
    $id    = $_POST['id_buku'];
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $stok  = $_POST['stok'];
    
    $query = "UPDATE buku SET judul='$judul', stok='$stok' WHERE id_buku='$id'";
    
    if(mysqli_query($conn, $query)) {
        $_SESSION['icon'] = "info";
        $_SESSION['msg'] = "Data Buku Berhasil Diperbarui!";
    }
    header("Location: admin.php");
    exit;
}

// --- 5. HAPUS BUKU ---
elseif ($aksi == 'hapus') {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // LANGKAH 1: Hapus dulu data di tabel peminjaman yang pakai id_buku ini
    mysqli_query($conn, "DELETE FROM peminjaman WHERE id_buku='$id'");
    
    // LANGKAH 2: Baru hapus bukunya
    $query = "DELETE FROM buku WHERE id_buku='$id'";
    
    if(mysqli_query($conn, $query)) {
        $_SESSION['icon'] = "warning";
        $_SESSION['msg'] = "Buku dan riwayat peminjamannya telah dihapus!";
    }
    header("Location: admin.php");
    exit;
}
?>
<?php 
// WAJIB: Ini harus ada di baris paling pertama agar pop-up muncul
session_start(); 
include 'koneksi.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Library Modern - 50+ Koleksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }
        .navbar { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1350&q=80');
            background-size: cover; background-position: center; color: white; padding: 60px 0;
        }
        .search-container { margin-top: -35px; position: relative; z-index: 10; }
        .book-card { border: none; border-radius: 15px; transition: 0.3s; height: 100%; background: #fff; overflow: hidden; }
        .book-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        .badge-category { background-color: #764ba2; color: white; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark py-3">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="navbar-brand fw-bold fs-4" href="index.php">📚 Perpustakaanku</a>
        <a href="login.php" class="btn btn-outline-light btn-sm rounded-pill px-4">Login Admin</a>
    </div>
</nav>

<header class="hero-section text-center">
    <div class="container">
        <h1 class="display-5 fw-bold">Jelajahi 50+ Koleksi Buku</h1>
        <p class="lead">Cari berdasarkan Judul, Penulis, atau Genre</p>
    </div>
</header>

<div class="container search-container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <form action="" method="GET" class="input-group input-group-lg shadow">
                <input type="text" name="search" class="form-control border-0 px-4" placeholder="Cari buku favoritmu..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                <button class="btn btn-white bg-white text-primary border-0 fw-bold px-4" type="submit">Cari</button>
            </form>
        </div>
    </div>
</div>

<div class="container mt-5 mb-5">
    <div class="row g-4">
        <?php
        $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
        
        $query = "SELECT buku.*, kategori.nama_kategori, penulis.nama_penulis 
                  FROM buku 
                  JOIN kategori ON buku.id_kategori = kategori.id_kategori
                  JOIN penulis ON buku.id_penulis = penulis.id_penulis";
        
        if ($search != '') {
            $query .= " WHERE buku.judul LIKE '%$search%' 
                        OR penulis.nama_penulis LIKE '%$search%' 
                        OR kategori.nama_kategori LIKE '%$search%'";
        }

        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
        ?>
            <div class="col-md-4 col-lg-3">
                <div class="card book-card h-100">
                    <div style="height: 220px; overflow: hidden;">
                        <img src="https://picsum.photos/seed/<?php echo $row['id_buku']; ?>/400/600" class="card-img-top" alt="Cover" style="object-fit: cover; height: 100%;">
                    </div>
                    
                    <div class="card-body">
                        <span class="badge badge-category mb-2"><?php echo $row['nama_kategori']; ?></span>
                        <h6 class="fw-bold mb-1 text-dark text-truncate"><?php echo $row['judul']; ?></h6>
                        <p class="text-muted small mb-2">By: <?php echo $row['nama_penulis']; ?></p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <small class="text-success fw-bold">Stok: <?php echo $row['stok']; ?></small>
                            <button class="btn btn-outline-primary btn-sm rounded-pill" 
                                    onclick="pinjamBuku(<?php echo $row['id_buku']; ?>, '<?php echo addslashes($row['judul']); ?>')" 
                                    <?php echo ($row['stok'] <= 0) ? 'disabled' : ''; ?>>
                                <?php echo ($row['stok'] <= 0) ? 'Habis' : 'Pinjam'; ?>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php 
            }
        } else {
            echo "<div class='text-center w-100 py-5'><h5>Buku tidak ditemukan ☹️</h5><a href='index.php'>Lihat Semua Buku</a></div>";
        }
        ?>
    </div>
</div>

<footer class="mt-5 pt-5 pb-4" style="background: #1a1c23; color: #a0aec0;">
    <div class="container text-center">
        <p class="small">&copy; 2026 <strong>Perpustakaanku_DB</strong>. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function pinjamBuku(id, judul) {
        Swal.fire({
            title: 'Pinjam Buku',
            text: "Masukkan nama Anda untuk meminjam '" + judul + "'",
            input: 'text',
            inputPlaceholder: 'Nama Lengkap Anda',
            showCancelButton: true,
            confirmButtonColor: '#764ba2',
            inputValidator: (value) => { if (!value) return 'Nama wajib diisi!' }
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'proses.php';
                const iId = document.createElement('input'); iId.type='hidden'; iId.name='id_buku'; iId.value=id;
                const iNm = document.createElement('input'); iNm.type='hidden'; iNm.name='nama_peminjam'; iNm.value=result.value;
                form.appendChild(iId); form.appendChild(iNm);
                document.body.appendChild(form); form.submit();
            }
        })
    }
</script>

<?php if(isset($_SESSION['msg'])): ?>
<script>
    Swal.fire({
        icon: '<?= $_SESSION['icon']; ?>',
        title: 'Pemberitahuan',
        text: '<?= $_SESSION['msg']; ?>',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });
</script>
<?php unset($_SESSION['msg'], $_SESSION['icon']); endif; ?>

</body>
</html>
<?php
session_start();
include 'koneksi.php';

// Proteksi Halaman
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard Admin | Manajemen Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
    body { background-color: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
    
    /* Navbar Styling */
    .navbar { background: linear-gradient(135deg, #1a1c23 0%, #2d3748 100%) !important; }

    /* Scroll Horizontal ala Netflix */
    .horizontal-scroll {
        display: flex; overflow-x: auto; gap: 1.5rem;
        padding: 20px 5px; scroll-behavior: smooth; scrollbar-width: none;
    }
    .horizontal-scroll::-webkit-scrollbar { display: none; }

    /* Ukuran Card Buku diperbesar */
    .book-card {
        min-width: 220px; max-width: 220px;
        flex: 0 0 auto; cursor: pointer; position: relative;
    }

    .book-cover {
        width: 100%; height: 320px; /* Ukuran Mantap */
        object-fit: cover; border-radius: 15px;
        transition: all 0.3s ease;
        border: 4px solid transparent;
    }

    /* Hilangkan Radio Button asli tapi fungsinya tetap jalan */
    .book-card input[type="radio"] { display: none; }

    /* Efek saat buku dipilih (Selected) */
    .book-card input[type="radio"]:checked + .card-content .book-cover {
        border-color: #4e73df;
        transform: scale(1.05);
        box-shadow: 0 10px 20px rgba(78, 115, 223, 0.4);
    }

    .book-card input[type="radio"]:checked + .card-content h6 {
        color: #4e73df !important; font-weight: bold;
    }

    .genre-section-title {
        font-size: 1.2rem; border-left: 5px solid #4e73df;
        padding-left: 15px; margin-top: 30px; color: #2d3748;
    }

    /* Sticky Header untuk Tombol Aksi */
    .action-header {
        position: sticky; top: 0; z-index: 1020;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
    }
    </style>
</head>
<body>

<nav class="navbar navbar-dark p-3 mb-4">
    <div class="container">
        <span class="navbar-brand h1 mb-0">⚙️ Admin Panel</span>
        <div>
            <a href="proses_admin.php?aksi=logout" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    
    <div class="card shadow-sm mb-5">
        <div class="card-header action-header py-3 d-flex justify-content-between align-items-center border-0">
            <h5 class="m-0 fw-bold text-primary">📚 Data Koleksi</h5>
            <div class="d-flex gap-2">
                <button class="btn btn-primary btn-sm px-3 rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="fas fa-plus"></i> Tambah Buku
                </button>
                <div class="vr mx-1"></div>
                <button id="btnEditPusat" class="btn btn-warning btn-sm text-white px-3 rounded-pill shadow-sm" onclick="triggerEdit()" disabled>
                    <i class="fas fa-edit"></i> Edit
                </button>
                <button id="btnHapusPusat" class="btn btn-danger btn-sm px-3 rounded-pill shadow-sm" onclick="triggerHapus()" disabled>
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </div>
        </div>

        <div class="card-body bg-light p-4">
        <?php
        $query_kat = mysqli_query($conn, "SELECT DISTINCT k.id_kategori, k.nama_kategori FROM kategori k JOIN buku b ON k.id_kategori = b.id_kategori ORDER BY k.nama_kategori ASC");
        
        if(mysqli_num_rows($query_kat) == 0) echo "<p class='text-center py-5'>Belum ada buku.</p>";

        while($kat = mysqli_fetch_assoc($query_kat)){
        ?>
            <h6 class="genre-section-title fw-bold"><?= strtoupper($kat['nama_kategori']) ?></h6>
            <div class="horizontal-scroll">
                <?php
                $id_kat = $kat['id_kategori'];
                $buku = mysqli_query($conn, "SELECT * FROM buku WHERE id_kategori = '$id_kat' ORDER BY id_buku DESC");
                while($b = mysqli_fetch_assoc($buku)){
                ?>
                <label class="book-card">
                    <input type="radio" name="pilih_buku" onclick="pilihBuku(<?= $b['id_buku'] ?>, '<?= addslashes($b['judul']) ?>', <?= $b['stok'] ?>)">
                    <div class="card-content">
                        <img src="https://picsum.photos/seed/<?= $b['id_buku']; ?>/400/600" class="book-cover shadow-sm">
                        <div class="mt-2 text-center">
                            <h6 class="mb-0 text-dark text-truncate small fw-bold" style="max-width: 180px;"><?= $b['judul'] ?></h6>
                            <span class="badge bg-white text-muted border mt-1" style="font-size: 0.7rem;">Stok: <?= $b['stok'] ?></span>
                        </div>
                    </div>
                </label>
                <?php } ?>
            </div>
        <?php } ?>
        </div>
    </div>

    <div class="card shadow-sm mb-5">
        <div class="card-header bg-white py-3">
            <h5 class="m-0 fw-bold text-success">📋 Aktivitas Peminjaman</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Peminjam</th><th>Buku</th><th>Tanggal</th><th>Status</th><th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q_pinjam = "SELECT p.*, a.nama_lengkap, b.judul FROM peminjaman p JOIN anggota a ON p.id_anggota = a.id_anggota JOIN buku b ON p.id_buku = b.id_buku ORDER BY p.id_pinjam DESC";
                        $res_pinjam = mysqli_query($conn, $q_pinjam);
                        while($p = mysqli_fetch_assoc($res_pinjam)) {
                            $bg = ($p['status'] == 'dipinjam') ? 'bg-warning' : 'bg-success';
                            echo "<tr>
                                    <td>{$p['nama_lengkap']}</td>
                                    <td>{$p['judul']}</td>
                                    <td>{$p['tgl_pinjam']}</td>
                                    <td><span class='badge $bg'>{$p['status']}</span></td>
                                    <td>";
                            if($p['status'] == 'dipinjam') {
                                echo "<button onclick=\"konfirmasiKembali({$p['id_pinjam']}, '{$p['judul']}')\" class='btn btn-sm btn-success rounded-pill px-3 shadow-sm'>Kembalikan</button>";
                            } else {
                                echo "<small class='text-muted'>Selesai</small>";
                            }
                            echo "</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="proses_admin.php" method="POST">
                <input type="hidden" name="aksi" value="tambah">
                <div class="modal-header"><h5>Tambah Buku</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <input type="text" name="judul" class="form-control mb-3" placeholder="Judul Buku" required>
                    <input type="number" name="stok" class="form-control mb-3" placeholder="Stok" required>
                    <select name="id_kategori" id="select_kategori" class="form-select mb-3" onchange="toggleOther('kategori')">
                        <?php 
                        $kat = mysqli_query($conn, "SELECT * FROM kategori");
                        while($k = mysqli_fetch_assoc($kat)) echo "<option value='{$k['id_kategori']}'>{$k['nama_kategori']}</option>";
                        ?>
                        <option value="other">-- Lainnya --</option>
                    </select>
                    <input type="text" name="kategori_baru" id="input_kategori_baru" class="form-control d-none mb-3" placeholder="Nama Genre Baru">
                    
                    <select name="id_penulis" id="select_penulis" class="form-select mb-3" onchange="toggleOther('penulis')">
                        <?php 
                        $pen = mysqli_query($conn, "SELECT * FROM penulis");
                        while($pn = mysqli_fetch_assoc($pen)) echo "<option value='{$pn['id_penulis']}'>{$pn['nama_penulis']}</option>";
                        ?>
                        <option value="other">-- Lainnya --</option>
                    </select>
                    <input type="text" name="penulis_baru" id="input_penulis_baru" class="form-control d-none mb-3" placeholder="Nama Penulis Baru">
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan</button></div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="proses_admin.php" method="POST">
                <input type="hidden" name="aksi" value="edit">
                <input type="hidden" name="id_buku" id="editId">
                <div class="modal-header"><h5>Edit Buku</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <label>Judul Buku</label><input type="text" name="judul" id="editJudul" class="form-control mb-2" required>
                    <label>Stok</label><input type="number" name="stok" id="editStok" class="form-control mb-2" required>
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-success">Update</button></div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    let selectedBuku = null;

    function pilihBuku(id, judul, stok) {
        selectedBuku = { id, judul, stok };
        document.getElementById('btnEditPusat').disabled = false;
        document.getElementById('btnHapusPusat').disabled = false;
    }

    function triggerEdit() {
        if(selectedBuku) {
            document.getElementById('editId').value = selectedBuku.id;
            document.getElementById('editJudul').value = selectedBuku.judul;
            document.getElementById('editStok').value = selectedBuku.stok;
            new bootstrap.Modal(document.getElementById('modalEdit')).show();
        }
    }

    function triggerHapus() {
        if(selectedBuku) konfirmasiHapus(selectedBuku.id, selectedBuku.judul);
    }

    function konfirmasiHapus(id, judul) {
        Swal.fire({
            title: 'Hapus Buku?',
            text: judul + " akan dihapus selamanya!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Ya, Hapus!'
        }).then((result) => {
            if (result.isConfirmed) window.location.href = 'proses_admin.php?aksi=hapus&id=' + id;
        })
    }

    function konfirmasiKembali(id, judul) {
        Swal.fire({
            title: 'Buku Kembali?',
            text: "Terima pengembalian '" + judul + "'?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            confirmButtonText: 'Ya, Terima!'
        }).then((result) => {
            if (result.isConfirmed) window.location.href = 'proses_kembali.php?id=' + id;
        })
    }

    function toggleOther(type) {
        var select = document.getElementById('select_' + type);
        var input = document.getElementById('input_' + type + '_baru');
        input.classList.toggle('d-none', select.value !== 'other');
        input.required = (select.value === 'other');
    }
    
</script>

<?php if(isset($_SESSION['msg'])): ?>
<script>
    Swal.fire({ icon: '<?= $_SESSION['icon']; ?>', title: 'Info', text: '<?= $_SESSION['msg']; ?>', timer: 2000, showConfirmButton: false });
</script>
<?php unset($_SESSION['msg'], $_SESSION['icon']); endif; ?>

</body>
</html>
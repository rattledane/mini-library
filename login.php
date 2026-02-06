<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Poppins', sans-serif; }
        .card { border-radius: 15px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
    </style>
</head>
<body>
    <div class="card p-4" style="width: 400px;">
        <div class="card-body text-center">
            <h3 class="fw-bold mb-4 text-primary">Admin Login</h3>
            <form action="proses_admin.php" method="POST">
                <input type="hidden" name="aksi" value="login">
                <div class="mb-3">
                    <input type="password" name="password" class="form-control py-2" placeholder="Masukkan Password Admin" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Masuk Sistem</button>
                <a href="index.php" class="btn btn-link mt-3 text-decoration-none text-muted">Kembali ke Beranda</a>
            </form>
        </div>
    </div>
</body>
</html>
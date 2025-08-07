<?php
session_start();

// Pastikan user login dan role adalah admin
if (!isset($_SESSION['user'])) {
    header('Location: ../page/login.php');
    exit;
}

if ($_SESSION['user']['role'] !== 'admin') {
    http_response_code(403);
    echo "Anda tidak memiliki izin untuk mengakses halaman ini.";
    exit;
}

require '../includes/config.php';

// Ambil data pengguna dari database
try {
    $sql = "SELECT id, username, role FROM users";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Terjadi kesalahan dalam mengambil data pengguna: " . htmlspecialchars($e->getMessage());
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .confirm-delete {
            color: red;
            font-weight: bold;
        }
        .error-message {
            color: red;
            font-weight: bold;
            display: none;
        }
    </style>
</head>

<body>
<nav class="navbar navbar-dark bg-primary fixed-top text-white d-flex align-items-center justify-content-center">
    <h3 class="m-0 text-center w-100">Daftar Pengguna</h3>
    <a href="../page/dashboard.php" class="btn btn-secondary position-absolute end-0 me-3">Kembali</a>
</nav>
<div class="container mt-5">
    <br>
    <h2 class="mb-4">Kelola Pengguna</h2>

    <!-- Form Tambah Pengguna -->
    <form action="../controllers/add_user.php" method="POST" class="mb-5" onsubmit="return validatePassword()">
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" name="username" id="username" class="form-control" placeholder="Masukkan username" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password" required minlength="6">
        </div>
        <div class="mb-3">
            <label for="confirm_password" class="form-label">Konfirmasi Password</label>
            <input type="password" id="confirm_password" class="form-control" placeholder="Masukkan ulang password" required minlength="6">
            <div id="password-error" class="error-message">Password dan konfirmasi password harus sama!</div>
        </div>
        <div class="mb-3">
            <label for="role" class="form-label">Role</label>
            <select name="role" id="role" class="form-select" required>
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Tambah</button>
    </form>

    <!-- Daftar Pengguna -->
    <h2 class="mb-4">Daftar Pengguna</h2>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Username</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($users)): ?>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['username']); ?></td>
                        <td><?= htmlspecialchars($user['role']); ?></td>
                        <td>
                            <button class="btn btn-danger btn-sm" onclick="confirmDelete('<?= $user['id'] ?>', '<?= htmlspecialchars($user['username']) ?>')">Hapus</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" class="text-center">Tidak ada data pengguna.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Anda yakin akan menghapus data ini?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <a id="confirmDeleteBtn" href="#" class="btn btn-danger">Hapus</a>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function validatePassword() {
        let password = document.getElementById("password").value;
        let confirmPassword = document.getElementById("confirm_password").value;
        let errorMessage = document.getElementById("password-error");
        
        if (password !== confirmPassword) {
            errorMessage.style.display = "block";
            return false;
        }
        errorMessage.style.display = "none";
        return true;
    }

    function confirmDelete(userId, username) {
        let modal = new bootstrap.Modal(document.getElementById('confirmModal'));
        document.getElementById('confirmModal').querySelector('.modal-body p').textContent = `Anda yakin akan menghapus pengguna "${username}"?`;
        document.getElementById('confirmDeleteBtn').href = `../controllers/delete_user.php?id=${userId}`;
        modal.show();
    }
</script>
</body>
</html>

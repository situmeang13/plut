<?php
include '../koneksi/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = mysqli_real_escape_string($koneksi, $_POST['role'] ?? 'petugas');

    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Username sudah digunakan!";
    } else {
        // Fix: Manual ID generation because AUTO_INCREMENT might be missing
        $max_id = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT MAX(id_user) as max_id FROM users"))['max_id'];
        $new_id = $max_id + 1;

        mysqli_query($koneksi, "INSERT INTO users (id_user, nama, username, password, role) VALUES ('$new_id', '$nama','$username','$password','$role')");

        header("Location: login.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - Inventaris App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .register-card {
            max-width: 800px;
            margin-top: 50px;
        }
        .register-header {
            color: #0d6efd;
        }
        @media (min-width: 768px) {
            .form-landscape {
                display: flex;
                gap: 20px;
            }
            .form-landscape .form-group {
                flex: 1;
            }
        }
    </style>
</head>
<body>
<div class="container d-flex justify-content-center">
    <div class="card shadow register-card p-4">
        <h2 class="text-center register-header mb-3">Inventaris App</h2>
        <h4 class="text-center mb-4">Register User</h4>

        <?php if(!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

        <form method="POST">
            <div class="form-landscape">
                <div class="form-group mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
            </div>

            <div class="form-landscape">
                <div class="form-group mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select">
                        <option value="admin">Admin</option>
                        <option value="petugas" selected>Petugas</option>
                    </select>
                </div>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-lg">Register</button>
            </div>
        </form>

        <p class="text-center mt-3">
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

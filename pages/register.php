<?php
session_start();
require_once '../includes/config.php';

if (is_logged_in()) {
    redirect('../index.php');
}

$error = '';
$success = '';

// Ambil daftar masjid untuk dropdown
$masjids = [];
$query = "SELECT * FROM masjid ORDER BY nama";
$result = $conn->query($query);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $masjids[] = $row;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = sanitize($_POST['nama']);
    $username = sanitize($_POST['username']);
    $password = password_hash(sanitize($_POST['password']), PASSWORD_DEFAULT);
    $role = sanitize($_POST['role']);
    $masjid_id = sanitize($_POST['masjid_id']);

    // Validasi username unik
    $check_query = "SELECT id FROM users WHERE username = '$username'";
    $check_result = $conn->query($check_query);

    if ($check_result->num_rows > 0) {
        $error = 'Username sudah digunakan';
    } else {
        // Insert ke tabel users
        $query = "INSERT INTO users (masjid_id, nama, username, password, role)
        VALUES ('$masjid_id', '$nama', '$username', '$password', '$role')";

        if ($conn->query($query)) {
            $user_id = $conn->insert_id;

            // Jika role Guru, insert ke tabel guru
            if ($role == 'Guru') {
                $guru_query = "INSERT INTO guru (user_id, masjid_id, nama)
                VALUES ('$user_id', '$masjid_id', '$nama')";
                $conn->query($guru_query);
            }

            // Jika role Murid, insert ke tabel murid
            if ($role == 'Murid') {
                $level = sanitize($_POST['level']);
                $murid_query = "INSERT INTO murid (user_id, masjid_id, nama, level, status_level)
                VALUES ('$user_id', '$masjid_id', '$nama', '$level', 'Aktif')";
                $conn->query($murid_query);
            }

            $success = 'Pendaftaran berhasil! Silakan login.';
        } else {
            $error = 'Terjadi kesalahan: ' . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Register - TPQ Masjid</title>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
        <link rel="stylesheet" href="../assets/css/all.min.css">
        <link rel="stylesheet" href="../assets/css/adminlte.min.css">
    </head>
    <body class="hold-transition register-page">
        <div class="register-box">
            <div class="register-logo">
                <a href="../index.php"><b>TPQ</b> Masjid</a>
            </div>

            <div class="card">
                <div class="card-body register-card-body">
                    <p class="login-box-msg">Daftar akun baru</p>

                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                        <div class="text-center">
                            <a href="login.php" class="btn btn-primary">Login Sekarang</a>
                        </div>
                    <?php else: ?>
                        <form action="" method="post">
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" placeholder="Nama lengkap" name="nama" required>
                                <div class="input-group-append">
                                    <div class="input-group-text">
                                        <span class="fas fa-user"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" placeholder="Username" name="username" required>
                                <div class="input-group-append">
                                    <div class="input-group-text">
                                        <span class="fas fa-envelope"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="input-group mb-3">
                                <input type="password" class="form-control" placeholder="Password" name="password" required>
                                <div class="input-group-append">
                                    <div class="input-group-text">
                                        <span class="fas fa-lock"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="input-group mb-3">
                                <select class="form-control" name="role" id="role" required>
                                    <option value="">Pilih Role</option>
                                    <option value="Guru">Guru</option>
                                    <option value="Murid">Murid</option>
                                </select>
                            </div>
                            <div class="input-group mb-3">
                                <select class="form-control" name="masjid_id" required>
                                    <option value="">Pilih Masjid</option>
                                    <?php foreach ($masjids as $masjid): ?>
                                        <option value="<?php echo $masjid['id']; ?>"><?php echo $masjid['nama']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="input-group mb-3" id="level-container" style="display: none;">
                                <select class="form-control" name="level">
                                    <option value="Iqro">Iqro</option>
                                    <option value="Quran">Quran</option>
                                    <option value="Tahfidz">Tahfidz</option>
                                </select>
                            </div>
                            <div class="row">
                                <div class="col-8">
                                    <div class="icheck-primary">
                                        <input type="checkbox" id="agreeTerms" name="terms" value="agree" required>
                                        <label for="agreeTerms">
                                            Saya setuju dengan <a href="#">syarat dan ketentuan</a>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <button type="submit" class="btn btn-primary btn-block">Daftar</button>
                                </div>
                            </div>
                        </form>

                        <a href="login.php" class="text-center">Sudah punya akun? Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <script src="../assets/js/jquery.min.js"></script>
        <script src="../assets/js/bootstrap.bundle.min.js"></script>
        <script src="../assets/js/adminlte.min.js"></script>
        <script>
            $(document).ready(function() {
                    $('#role').change(function() {
                            if ($(this).val() == 'Murid') {
                                $('#level-container').show();
                            } else {
                                $('#level-container').hide();
                            }
                    });
            });
        </script>
    </body>
</html>

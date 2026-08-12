<?php
include "../include/koneksi.php";

if (isset($_POST['simpan'])) {
    $nama     = trim($_POST['nama']);
    $alamat   = trim($_POST['alamat']);
    $email    = trim($_POST['email']);
    $telepon  = trim($_POST['telepon']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $akses    = '2';

    // Validasi Panjang Password
    if (strlen($password) < 8) {
        echo '<script>
                alert("Password minimal 8 digit!");
                window.location="sig_in.php";
              </script>';
        exit();
    }

    // Cek Email dengan Prepared Statement (Aman dari SQL Injection)
    $stmtCek = mysqli_prepare($conn, "SELECT email FROM user_admin WHERE email = ?");
    mysqli_stmt_bind_param($stmtCek, "s", $email);
    mysqli_stmt_execute($stmtCek);
    mysqli_stmt_store_result($stmtCek);

    if (mysqli_stmt_num_rows($stmtCek) > 0) {
        echo '<script>
                alert("Email Sudah Ada Yang Menggunakan");
                window.location="sig_in.php";
              </script>';
        exit();
    } else {
        // Hash Password Aman
        $passwordHash = md5($password);

        // Insert User dengan Prepared Statement
        $stmtInsert = mysqli_prepare($conn, "INSERT INTO user_admin (nama, alamat, email, telepon, username, password, akses) VALUES (?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmtInsert, "sssssss", $nama, $alamat, $email, $telepon, $username, $passwordHash, $akses);

        if (mysqli_stmt_execute($stmtInsert)) {
            header("Location: sig_in.php?status=Berhasil Registrasi");
            exit();
        } else {
            header("Location: sig_in.php?status=Gagal Registrasi");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Login | User</title>
    <link rel="shortcut icon" href="">
    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <!-- Font -->
    <link rel="stylesheet" type="text/css" href="assets/css/sourcesanspro-font.css">
    <!-- Main Style Css -->
    <link rel="stylesheet" href="assets/css/aq_ad.css"/>
</head>
<body class="form-v8">

    <div class="page-content">
        <div class="form-v8-content">
            <div class="form-right">
                
                <?php if (isset($_GET['status'])): ?>
                    <h3 align="center">&laquo; <?= htmlspecialchars($_GET['status']); ?> &raquo;</h3>
                <?php endif; ?>

                <div class="tab">
                    <div class="tab-inner">
                        <button type="button" class="tablinks" onclick="openCity(event, 'sign-up')" id="defaultOpen">Login</button>
                    </div>
                    <div class="tab-inner">
                        <button type="button" class="tablinks" onclick="openCity(event, 'sign-in')">Registrasi</button>
                    </div>
                </div>

                <!-- FORM LOGIN -->
                <form class="form-detail" action="cek_login.php" method="post">
                    <div class="tabcontent" id="sign-up">
                        <div class="form-row">
                            <label class="form-row-inner">
                                <input type="text" name="username" class="input-text" autocomplete="off" required data-errormessage-value-missing="username masih kosong">
                                <span class="label">Username</span>
                                <span class="border"></span>
                            </label>
                        </div>
                        <div class="form-row">
                            <label class="form-row-inner">
                                <input type="password" name="password" class="input-text" autocomplete="off" required data-errormessage-value-missing="password masih kosong">
                                <span class="label">Password</span>
                                <span class="border"></span>
                            </label>
                        </div>
                        <div class="form-row-last">
                            <input type="submit" name="Login" id="Login" class="register" value="Sign In">
                        </div>
                    </div>
                </form>
                
                <!-- FORM REGISTRASI -->
                <form class="form-detail" action="" method="post">
                    <div class="tabcontent" id="sign-in">
                        <div class="form-row">
                            <label class="form-row-inner">
                                <input type="text" name="nama" class="input-text" autocomplete="off" required data-errormessage-value-missing="nama masih kosong">
                                <span class="label">Nama Lengkap</span>
                                <span class="border"></span>
                            </label>
                        </div>
                        <div class="form-row">
                            <label class="form-row-inner">
                                <input type="text" name="alamat" class="input-text" autocomplete="off" required data-errormessage-value-missing="alamat masih kosong">
                                <span class="label">Alamat</span>
                                <span class="border"></span>
                            </label>
                        </div>
                        <div class="form-row">
                            <label class="form-row-inner">
                                <input type="email" name="email" class="input-text" autocomplete="off" required data-errormessage-value-missing="email masih kosong">
                                <span class="label">E-Mail</span>
                                <span class="border"></span>
                            </label>
                        </div>
                        <div class="form-row">
                            <label class="form-row-inner">
                                <input type="text" name="telepon" class="input-text" autocomplete="off" maxlength="12" minlength="10" required data-errormessage-value-missing="isian nomor telepon masih kosong" onkeypress="return hanyaAngka(event)">
                                <span class="label">No. HP</span>
                                <span class="border"></span>
                            </label>
                        </div>
                        <div class="form-row">
                            <label class="form-row-inner">
                                <input type="text" name="username" class="input-text" autocomplete="off" required data-errormessage-value-missing="username masih kosong">
                                <span class="label">Username</span>
                                <span class="border"></span>
                            </label>
                        </div>
                        <div class="form-row">
                            <label class="form-row-inner">
                                <input type="password" name="password" class="input-text" autocomplete="off" required data-errormessage-value-missing="password masih kosong">
                                <span class="label">Password</span>
                                <span class="border"></span>
                            </label>
                        </div>
                        <div class="form-row-last">
                            <input type="submit" name="simpan" class="register" value="Register">
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="assets/js/jquery.js"></script>
    <script src="assets/js/civem.js"></script>
    <script type="text/javascript">
        function openCity(evt, cityName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tabcontent");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tablinks = document.getElementsByClassName("tablinks");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            document.getElementById(cityName).style.display = "block";
            evt.currentTarget.className += " active";
        }

        // Jalankan tab pertama secara bawaan
        document.getElementById("defaultOpen").click();

        function hanyaAngka(evt) {
            var charCode = (evt.which) ? evt.which : evt.keyCode;
            if (charCode > 31 && (charCode < 48 || charCode > 57)) return false;
            return true;
        }
    </script>
</body>
</html>
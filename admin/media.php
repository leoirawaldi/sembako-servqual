<?php
session_start();
if(empty($_SESSION['id_admin'])){
	echo "
		<script type='text/javascript'>
			alert('Mohon maaf, Silahkan Login Terlebih Dahulu.');
			window.location.href='sig_in.php';
		</script>
	";
}
elseif(isset($_SESSION['id_admin']) AND isset($_SESSION['akses'])){
include "../include/koneksi.php";
include("../include/fungsi_indotgl.php");
include ("../include/akses.php");
$akses=$_SESSION['akses'];
error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));
date_default_timezone_set('Asia/Makassar');

// ==== Proses simpan balasan / edit / hapus komentar (hanya admin/akses 1) ====
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['aksi'])){

	if($akses == '1'){

		if($_POST['aksi'] == 'balas_komentar'){
			$id_survey_balas = $_POST['id_survey'];
			$teks_balasan    = trim($_POST['balasan']);

			$stmt = mysqli_prepare($conn, "UPDATE survey SET balasan = ? WHERE id_survey = ?");
			mysqli_stmt_bind_param($stmt, "ss", $teks_balasan, $id_survey_balas);
			mysqli_stmt_execute($stmt);
			mysqli_stmt_close($stmt);

			$_SESSION['flash_success'] = "Balasan komentar berhasil dikirim.";
		}
		elseif($_POST['aksi'] == 'edit_komentar'){
			$id_survey_edit = $_POST['id_survey'];
			$teks_komentar  = trim($_POST['isi_pesan']);

			$stmt = mysqli_prepare($conn, "UPDATE survey SET isi_pesan = ? WHERE id_survey = ?");
			mysqli_stmt_bind_param($stmt, "ss", $teks_komentar, $id_survey_edit);
			mysqli_stmt_execute($stmt);
			mysqli_stmt_close($stmt);

			$_SESSION['flash_success'] = "Komentar berhasil diubah.";
		}
		elseif($_POST['aksi'] == 'hapus_komentar'){
			$id_survey_hapus = $_POST['id_survey'];

			$stmt = mysqli_prepare($conn, "DELETE FROM survey WHERE id_survey = ?");
			mysqli_stmt_bind_param($stmt, "s", $id_survey_hapus);
			mysqli_stmt_execute($stmt);
			mysqli_stmt_close($stmt);

			$_SESSION['flash_success'] = "Komentar berhasil dihapus.";
		}
	}
	else{
		$_SESSION['flash_error'] = "Anda tidak memiliki akses untuk melakukan aksi ini.";
	}

	// Redirect supaya tidak resubmit form saat refresh, lalu keluar
	header("Location: media.php");
	exit();
}

// ==== Ambil data komentar (kolom isi_pesan) dari tabel survey ====
// Variabel koneksi mysqli di koneksi.php bernama $conn.
$list_komentar = [];
$q_komentar = "SELECT id_survey, nama, isi_pesan, balasan, dateSurvey
               FROM survey
               WHERE isi_pesan IS NOT NULL AND isi_pesan != ''
               ORDER BY dateSurvey DESC, id_survey DESC
               LIMIT 10";
$r_komentar = mysqli_query($conn, $q_komentar);
if($r_komentar){
	while($row_komentar = mysqli_fetch_assoc($r_komentar)){
		$list_komentar[] = $row_komentar;
	}
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="A fully featured admin theme which can be used to build CRM, CMS, etc.">
        <meta name="author" content="Coderthemes">

        <link rel="shortcut icon" href="assets/images/logo.jpg">

        <title>Admin-Servqual</title>

        <!-- DataTables -->
         <link href="plugins/datatables/jquery.dataTables.min.css" rel="stylesheet" type="text/css"/>
        <link href="plugins/datatables/buttons.bootstrap.min.css" rel="stylesheet" type="text/css"/>
        <link href="plugins/datatables/fixedHeader.bootstrap.min.css" rel="stylesheet" type="text/css"/>
        <link href="plugins/datatables/responsive.bootstrap.min.css" rel="stylesheet" type="text/css"/>
        <link href="plugins/datatables/scroller.bootstrap.min.css" rel="stylesheet" type="text/css"/>
        <link href="plugins/datatables/dataTables.colVis.css" rel="stylesheet" type="text/css"/>
        <link href="plugins/datatables/dataTables.bootstrap.min.css" rel="stylesheet" type="text/css"/>
        <link href="plugins/datatables/fixedColumns.dataTables.min.css" rel="stylesheet" type="text/css"/>
        <link rel="stylesheet" href="plugins/tooltipster/tooltipster.bundle.min.css">
        <!-- App css -->
        
        <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/core.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/components.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/icons.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/pages.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/menu.css" rel="stylesheet" type="text/css" />
        <link href="assets/css/responsive.css" rel="stylesheet" type="text/css" />
		<link rel="stylesheet" href="plugins/switchery/switchery.min.css">

        <script src="assets/js/modernizr.min.js"></script>
        <script src="assets/js/jquery.js%3bjsessionid=A2BE85636D64DC5AE3405D6B5999BC06"></script>
        <script src="assets/js/civem.js%3bjsessionid=A2BE85636D64DC5AE3405D6B5999BC06"></script>
    </head>

    <body>

        <!-- Navigation Bar-->
        <header id="topnav">
            <div class="topbar-main">
                <div class="container">
                    <div class="menu-extras">
                        <ul class="nav navbar-nav navbar-right pull-right">
                            <li class="dropdown navbar-c-items">
                                <a href="" class="dropdown-toggle waves-effect waves-light profile" data-toggle="dropdown" aria-expanded="true">
                                <?php
                                $foto=$ran['foto'];
                                if(empty($foto)){
                                ?>
                                <img src="foto_admin/default.png" alt="user-img" class="img-circle">
                                <?php
                                } else{
                                ?>
                                <img src="<?php echo "foto_admin/".$foto; ?>" alt="user-img" class="img-circle">
                                <?php } ?>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-right arrow-dropdown-menu arrow-menu-right user-list notify-list">
                                    <li class="text-center">
                                        <h5><?php echo $ran['nama']; ?></h5>
                                    </li>
                                    <li><a href="?module=user&id=<?php echo $ran['id_admin'];?>"><i class="ti-user m-r-5"></i> Profile</a></li>
                                    <li><a href="logout.php"><i class="ti-power-off m-r-5"></i> Logout</a></li>
                                </ul>
                            </li>
                        </ul>
                        <div class="menu-item">
                            <!-- Mobile menu toggle-->
                            <a class="navbar-toggle">
                                <div class="lines">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </div>
                            </a>
                            <!-- End mobile menu toggle-->
                        </div>
                    </div>
                    <!-- end menu-extras -->

                </div> <!-- end container -->
            </div>
            <!-- end topbar-main -->
<?php include "head.php"; ?>
</header>
        <!-- End Navigation Bar-->

<div class="wrapper">
<div class="container">
<?php include "konten.php"; ?>

    <!-- ==== Section Komentar Pelanggan ==== -->
    <div class="row">
        <div class="col-sm-12">
            <?php if(isset($_SESSION['flash_success'])): ?>
                <div class="alert alert-success alert-dismissible" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <i class="ti-check"></i> <?php echo htmlspecialchars($_SESSION['flash_success']); ?>
                </div>
                <?php unset($_SESSION['flash_success']); ?>
            <?php endif; ?>
            <?php if(isset($_SESSION['flash_error'])): ?>
                <div class="alert alert-danger alert-dismissible" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <i class="ti-alert"></i> <?php echo htmlspecialchars($_SESSION['flash_error']); ?>
                </div>
                <?php unset($_SESSION['flash_error']); ?>
            <?php endif; ?>
            <div class="panel panel-color panel-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Komentar Terbaru dari Pelanggan</h3>
                </div>
                <div class="panel-body">
                    <?php if(empty($list_komentar)): ?>
                        <p class="text-muted">Belum ada komentar dari pelanggan.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Nama</th>
                                        <th>Komentar</th>
                                        <th>Balasan Admin</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($list_komentar as $k): ?>
                                    <tr>
                                        <td>
                                            <?php
                                            // Pakai fungsi tgl_indo() dari fungsi_indotgl.php kalau tersedia,
                                            // kalau tidak ada fallback ke format date() biasa.
                                            if(function_exists('tgl_indo')){
                                                echo tgl_indo($k['dateSurvey']);
                                            } else {
                                                echo date('d-m-Y', strtotime($k['dateSurvey']));
                                            }
                                            ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($k['nama']); ?></td>
                                        <td>
                                                <?php echo nl2br(htmlspecialchars($k['isi_pesan'])); ?>
                                        </td>
                                        <td>
                                            <?php if($akses == '1'): ?>
                                                <!-- Admin bisa mengisi/mengedit balasan langsung -->
                                                <form method="POST" action="media.php" class="form-balas-komentar">
                                                    <input type="hidden" name="aksi" value="balas_komentar">
                                                    <input type="hidden" name="id_survey" value="<?php echo htmlspecialchars($k['id_survey']); ?>">
                                                    <textarea name="balasan" class="form-control" rows="2" placeholder="Tulis balasan..."><?php echo htmlspecialchars($k['balasan']); ?></textarea>
                                                    <button type="submit" class="btn btn-primary btn-sm m-t-5">
                                                        <i class="ti-check"></i> Simpan Edit
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <?php if(!empty($k['balasan'])): ?>
                                                    <?php echo nl2br(htmlspecialchars($k['balasan'])); ?>
                                                <?php else: ?>
                                                    <span class="text-muted"><i>Belum dibalas</i></span>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <!-- ==== End Section Komentar Pelanggan ==== -->

                <!-- Footer -->
                <footer class="footer text-right">
                    <div class="container">
                        <div class="row">
                            <div class="col-xs-12 text-center">
                                Copyright &copy; <?php echo date('Y');?>. Toko Sembako Yono Jaya
                            </div>
                        </div>
                    </div>
                </footer>
                <!-- End Footer -->

            </div>
        </div>



        <!-- jQuery  -->
        <script src="assets/js/jquery.min.js"></script>
        <script src="assets/js/bootstrap.min.js"></script>
        <script src="assets/js/detect.js"></script>
        <script src="assets/js/fastclick.js"></script>
        <script src="assets/js/jquery.blockUI.js"></script>
        <script src="assets/js/waves.js"></script>
        <script src="assets/js/jquery.slimscroll.js"></script>
        <script src="assets/js/jquery.scrollTo.min.js"></script>
        <script src="plugins/switchery/switchery.min.js"></script>

        <!-- Counter js  -->
        <script src="plugins/waypoints/jquery.waypoints.min.js"></script>
        <script src="plugins/counterup/jquery.counterup.min.js"></script>
        <!--Morris Chart-->

        <!--Morris Chart-->
        <script src="plugins/datatables/jquery.dataTables.min.js"></script>
        <script src="plugins/datatables/dataTables.bootstrap.js"></script>

        <script src="plugins/datatables/dataTables.buttons.min.js"></script>
        <script src="plugins/datatables/buttons.bootstrap.min.js"></script>
        <script src="plugins/datatables/jszip.min.js"></script>
        <script src="plugins/datatables/pdfmake.min.js"></script>
        <script src="plugins/datatables/vfs_fonts.js"></script>
        <script src="plugins/datatables/buttons.html5.min.js"></script>
        <script src="plugins/datatables/buttons.print.min.js"></script>
        <script src="plugins/datatables/dataTables.fixedHeader.min.js"></script>
        <script src="plugins/datatables/dataTables.keyTable.min.js"></script>
        <script src="plugins/datatables/dataTables.responsive.min.js"></script>
        <script src="plugins/datatables/responsive.bootstrap.min.js"></script>
        <script src="plugins/datatables/dataTables.scroller.min.js"></script>
        <script src="plugins/datatables/dataTables.colVis.js"></script>
        <script src="plugins/datatables/dataTables.fixedColumns.min.js"></script>

        <!-- Dashboard init -->
        <script src="plugins/tooltipster/tooltipster.bundle.min.js"></script>
        <script src="assets/pages/jquery.tooltipster.js"></script>
        <!-- App js -->
        <script src="assets/js/jquery.core.js"></script>
        <script src="assets/js/jquery.app.js"></script>

        <script>
            $(document).ready(function () {
                $('#datatable').dataTable();
                $('#datatable-keytable').DataTable({keys: true});
                $('#datatable-responsive').DataTable();
                $('#datatable-colvid').DataTable({
                    "dom": 'C<"clear">lfrtip',
                    "colVis": {
                        "buttonText": "Change columns"
                    }
                });
                $('#datatable-scroller').DataTable({
                    ajax: "plugins/datatables/json/scroller-demo.json",
                    deferRender: true,
                    scrollY: 380,
                    scrollCollapse: true,
                    scroller: true
                });
                var table = $('#datatable-fixed-header').DataTable({fixedHeader: true});
                var table = $('#datatable-fixed-col').DataTable({
                    scrollY: "300px",
                    scrollX: true,
                    scrollCollapse: true,
                    paging: false,
                    fixedColumns: {
                        leftColumns: 1,
                        rightColumns: 1
                    }
                });
            });
            TableManageButtons.init();

        </script>

    </body>
</html>
<?php
}
else{  
}
?>
<?php
session_start();
if(empty($_SESSION['id_admin']))
error_reporting(E_ALL^(E_NOTICE));
include "../../../include/koneksi.php";
include "../../../include/fungsi_indotgl.php"; 
include "../../../include/fungsi_print.php"; 
if($_SESSION['id_admin']==""){
	echo "<script>parent.location ='media.php';</script>";
	exit;
}
if (isset($_SESSION['id_admin'])){
	date_default_timezone_set("Asia/Jakarta");
	?>
<script type="text/javascript">
	window.print() 
	</script>

	<style type="text/css">
	#print {
		margin:auto;
		border:0px solid #2A9FAA;
		text-align:center;
		font-family:"Century Gothic", Courier, monospace;
		width:1000px;
		font-size:13px;
	}
	#print .title {
		margin:20px;
		text-align:right;
		font-family:"Courier New", Courier, monospace;
		font-size:13px;
	}
	#print span {
		text-align:center;
		font-family:"Trebuchet MS", Arial, Helvetica, sans-serif;	
		font-size:18px;
	}
	#print table {
		border-collapse:collapse;
		width:100%;
		margin:10px;
	}
	#print .table1 {
		border-collapse:collapse;
		width:80%;
		text-align:center;
	}
	#print .table2 {
		margin:20px;
		border-collapse:collapse;;
		width:100%;
	}
	#print table hr {
		border:3px dashed #A0A0A4;

	}
	#print .ttd1 {
		margin-right:200px;
	}
	#print .ttd2 {
		float:right;
		width:400px;
	}
	#print table th {
		color:#000;
		font-family:"Century Gothic", Courier, monospace;
		font-size:14px;
	}
	#print table td {
		color:#000;
		font-family:"Century Gothic", Courier, monospace;
		font-size:13px;
	}

	#print .grand {
		width:700px;
		padding:10px;
		text-align:left;	
	}
	#print .grand table {
		margin-left:-90px;	
	}
	#logo{
		width:111px;
		height:90px;
		padding-top:10px;	
		margin-left:10px;
	}

	h2,h3{
		margin: 0px 0px 0px 0px;
	}
	</style>

	<title>Hasil-analisis</title>
	<?php
	$tanggal = tgl_indo(date("Y-m-d"));
	$jam     = date("H:i:s");
	$hari_ini = $seminggu[$hari];
	?>
<div id="print">
<table class='table1'>
<tr>
<td align="left"><img src='../../assets/images/logo.jpg' height="80" width="80"></td>
<td>
<h1>TOKO SEMBAKO YONO JAYA</h1>
<h2>Jl. Langsat, Sentang, Kisaran Timur</h2>
<h2>Telp (0623) 4191, HP : 0852 7096 6063</h2>
<h2>EMAIL : sembakoyono@yahoo.com</h2>
</td>
</tr>
</table>	
<strong><hr></strong>
<h3>HASIL SURVEY KEPUASAN PELANGGAN</h3>
<table class="table" border="1">
<tr>
<th>No.</th>
<th colspan='2'><center> Variabel </center></th>
<th bgcolor="#D43F55"><center><b>Nilai Kinerja</b></center></th>
<th bgcolor="#00BF55"><center><b>Nilai Harapan</b></center></th>
<th bgcolor="#2A7FAA"><center><b>GAP (NK-NH)</b></center></th>
<th bgcolor="#FFFFAA"><center> Nilai Servqual </center></th>
<th width="90" bgcolor="#D45F55"><center> Keterangan </center></th>
			</tr>
<?php
$ql = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM survey");
			$no = 1;
			$sql = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM dimensi");
			while($data = mysqli_fetch_array($sql)){
				$id = $data['id_dimensi'];
				echo "<tr valign='top'>
						<th>($no)</th>
						<th colspan='2' bgcolor='#66CC66'>$data[nama_dimensi]</th>
						<td bgcolor='#66CC66' colspan='10'></td>
					</tr>";
					
$hasil = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM variabel, dimensi WHERE variabel.id_dimensi = '$id' AND variabel.id_dimensi = dimensi.id_dimensi ORDER BY dimensi.id_dimensi");
$n_dimensi = mysqli_num_rows($hasil);
$tot_responden = mysqli_num_rows($ql);
				$i = 1;
				while ($r = mysqli_fetch_array($hasil)){
				
					echo "<tr>
							<td> </td>
							<td>$i </td>
							<td>$r[pertanyaan]</td>";
$kr = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT SUM(nilai_kinerja) As total FROM nilai_variabel WHERE id_variabel = '$r[id_variabel]'");
while($kj = mysqli_fetch_array($kr)){
$tot_kinerja = $kj['total']/$tot_responden;
echo "<td><center>".number_format($tot_kinerja,2,',','.')."</center></td>";
}
$hr = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT SUM(nilai_harapan) As harapan FROM nilai_harapan WHERE id_variabel = '$r[id_variabel]'");
while($h = mysqli_fetch_array($hr)){
$tot_harapan = $h['harapan']/$tot_responden;
$gap = $tot_kinerja - $tot_harapan;
$tot_servqual = $tot_kinerja / $tot_harapan;
$ket =$tot_servqual;
if ($tot_servqual>3.01) 
$ket="<font color='#008800'>Sangat Puas</font>"; 
else if ($tot_servqual<=3.01 AND $tot_servqual>1.0)
$ket="<font color='#008800'>Sangat Puas</font>"; 
else if ($tot_servqual<=1.0 AND $tot_servqual>0.69)
$ket="<font color='#FF9900'>Puas</font>"; 
else if ($tot_servqual<=0 AND $tot_servqual>0.69) 
$ket="<font color='#BB0000'>Tidak Puas</font>"; 
else
$ket="<font color='#BB0000'>Tidak Puas</font>";

echo "<td><center>".number_format($tot_harapan,2,',','.')."</center></td>";
}

echo "<td><center>".number_format($gap,2,',','.')." </center></td>
<td><center>".number_format($tot_servqual,2,',','.')." </center></td>
<td> &nbsp; $ket </td></tr>";
					$i++;
				}
				echo "<br>";
				$no++;
			}
			?>
		</table>
</div>
<?php
$persentasi=round($tot_kinerja/$tot_harapan *100);
// keterangan
$grade =$persentasi;
if ($persentasi>100) 
$grade="<font color='#008800'>Sangat Puas</font>"; 
else if ($persentasi<=100 AND $persentasi>70)
$grade="<font color='#008800'>Puas</font>"; 
else if ($persentasi<=70 AND $persentasi>40)
$grade="<font color='#FF9900'>Cukup Puas</font>"; 
else if ($persentasi<=0 AND $persentasi>40) 
$grade="<font color='#BB0000'>Tidak Puas</font>"; 
else
$grade="<font color='#BB0000'>Tidak Puas</font>";
echo "
 Dari Seluruh responden yang mengisi kuisioner terdapat nilai $persentasi%, dapat dikatakan responden $grade";
?> 
<br>
<div id="print">	
<table class="ttd2" align="right">
<tr>
<td width="100px" style="padding:20px 20px 20px 20px;" align="center">
<font face="Tahoma, Geneva, sans-serif" size="2"> Kisaran, <?php echo "$tanggal";?> <br>Pimpinan, </font>
                                 <br><br><br><br><br><br>
<strong><u>YONO SUDARSO</u><br></strong><small></small>


</td>
</tr>
</table>
</div>
<?php
}else{
	exit;
}
?>
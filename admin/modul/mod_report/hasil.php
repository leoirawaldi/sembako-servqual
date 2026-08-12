<!--sub-heard-part-->
<div class="sub-heard-part">
<ol class="breadcrumb m-b-0">
<li><a href="media.php">Home</a></li>
<li><a href="modul/mod_report/cetak_hasil.php" target="_blank">Print</a></li>
<li class="active">Tables</li>

</ol>
</div>
<!--//sub-heard-part-->
<table class="table table-striped table-bordered table-hover table-colored-bordered table-bordered-danger" >
<tr>
<th class="table-colored-full table-full-inverse">No.</th>
<th class="table-colored-full table-full-inverse" colspan='2'><center> Variabel </center></th>
<th class="table-colored-full table-full-inverse"><center><b>Nilai Kinerja</b></center></th>
<th class="table-colored-full table-full-inverse"><center><b>Nilai Harapan</b></center></th>
<th class="table-colored-full table-full-inverse"><center><b>GAP (NK-NH)</b></center></th>
<th class="table-colored-full table-full-inverse"><center> Nilai Servqual </center></th>
<th class="table-colored-full table-full-inverse"><center> Keterangan </center></th>
			</tr>
<?php
$ql = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM survey");
			$no = 1;
			$sql = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM dimensi");
			while($data = mysqli_fetch_array($sql)){
				$id = $data['id_dimensi'];
				echo "<tr valign='top'>
						<th>($no)</th>
						<th colspan='2' class='table-colored-full table-full-success'>$data[nama_dimensi]</th>
						<td class='table-colored-full table-full-success' colspan='10'></td>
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
// total nilai kinerja
$kr = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT SUM(nilai_kinerja) As kinerja FROM nilai_variabel WHERE id_variabel = '$r[id_variabel]'");
while($kj = mysqli_fetch_array($kr)){
$tot_kinerja = $kj['kinerja']/$tot_responden;
echo "<td>".number_format($tot_kinerja,2,',','.')."</td>";
}

// total nilai harapan
$hr = mysqli_query($GLOBALS["___mysqli_ston"], "SELECT SUM(nilai_harapan) As harapan FROM nilai_harapan WHERE id_variabel = '$r[id_variabel]'");
while($h = mysqli_fetch_array($hr)){
$tot_harapan = $h['harapan']/$tot_responden;

//mencari nilai gap
$gap = $tot_kinerja - $tot_harapan;

// mencari nilai servqual
$tot_servqual = $tot_kinerja / $tot_harapan;

// keterangan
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

echo "<td>".number_format($tot_harapan,2,',','.')."</td>";
}

echo "<td>".number_format($gap,2,',','.')." </td>
<td>".number_format($tot_servqual,2,',','.')." </td>
<td>$ket </td></tr>";
					$i++;
				}
				echo "<br>";
				$no++;
			} 
			?>
		</table>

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
<a href="modul/mod_report/cetak_hasil.php" target="_blank"><button class="btn btn-outline btn-success btn-sm" title="Print"><i class="fa fa-print"></i> Cetak</button></a>
<!--//end--> 
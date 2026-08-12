<!--sub-heard-part-->
<div class="sub-heard-part">
<ol class="breadcrumb m-b-0">
<li><a href="media.php">Home</a></li>
<li class="active">Tables</li>
</ol>
</div>
<!--//sub-heard-part-->

<div class="row">
<div class="col-lg-12">
<div class="panel panel-primary">
<div class="panel-heading"> Tabel Data Detail Nilai Kinerja</div>
<div class="panel-body">

<!-- tables -->
<table class="table table-striped table-bordered table-hover" id="datatable">
<thead>
<tr>
<th class="table-colored-full table-full-inverse" width="10"><b>No.</b></th>
<th class="table-colored-full table-full-inverse"><b>Nama Responden</b></th>
<th class="table-colored-full table-full-inverse"><b>Dimensi</b></th>
<th class="table-colored-full table-full-inverse"><b>Pertanyaan</b></th>
<th class="table-colored-full table-full-inverse"><b>Nilai Kinerja</b></th>
</tr>
</thead>

<?php
$view=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT nilai_variabel.id_survey, nilai_variabel.nilai_kinerja, survey.nama, variabel.id_variabel, variabel.id_variabel, variabel.pertanyaan,nilai_variabel.id_dimensi, dimensi.nama_dimensi
FROM (((nilai_variabel
INNER JOIN survey ON nilai_variabel.id_survey = survey.id_survey)
INNER JOIN dimensi ON nilai_variabel.id_dimensi = dimensi.id_dimensi)
INNER JOIN variabel ON nilai_variabel.id_variabel = variabel.id_variabel);");
$no=1;
while($data=mysqli_fetch_array($view)){;
?>
<tr>
<?php
        echo "
        <td><center>$no</center></td>
        <td>$data[nama]</td>
        <td>$data[nama_dimensi]</td>
        <td>$data[pertanyaan]</td>
        <td>$data[nilai_kinerja]</td>
        ";
           ?>     
</tr>
             <?php $no++;}?>
</table>
</div>
</div>
</div>
  <!--END PAGE CONTENT -->

 <!-- Modal Popup untuk delete--> 
<div class="modal fade" id="modal_delete">
  <div class="modal-dialog">
    <div class="modal-content" style="margin-top:100px;">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" style="text-align:center;">Anda yakin akan menghapus data ini.. ?</h4>
      </div>
                
      <div class="modal-footer" style="margin:0px; border-top:0px; text-align:center;">
        <a href="#" class="btn btn-danger btn-sm" id="delete_link">Hapus</a>
        <button type="button" class="btn btn-success btn-sm" data-dismiss="modal">Cancel</button>
      </div>
    </div>
  </div>
</div>

<!-- Javascript untuk popup modal Delete--> 
<script type="text/javascript">
    function confirm_modal(delete_url)
    {
      $('#modal_delete').modal('show', {backdrop: 'static'});
      document.getElementById('delete_link').setAttribute('href' , delete_url);
    }
</script>      


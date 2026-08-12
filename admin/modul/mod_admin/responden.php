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
<div class="panel-heading"> Tabel Data Responden</div>
<div class="panel-body">

<!-- tables -->
<table class="table table-striped table-bordered table-hover" id="datatable">
<thead>
<tr>
<th width="10"><b>No.</b></th>
<th><b>Tanggal Voting</b></th>
<th><b>Nama Responden</b></th>
<th><b>Alamat </b></th>
<th><b>Email </b></th>
<th><b>Telepon</b></th>
<th><b>Komentar</b></th>
<th><b><center>Aksi</center></b></th>
</tr>
</thead>
                                      
<?php
$view=mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM survey ORDER BY id_survey DESC");
$no=1;
while($data=mysqli_fetch_array($view)){
	$input = tgl_indo($data['dateSurvey']);
?>
<tr>
<?php
	      echo "
	      <td><center>$no</center></td>
		  <td>$input</td>
	      <td>$data[nama]</td>
		  <td>$data[alamat]</td>
		 <td>$data[email]</td>
		 <td>$data[telepon]</td>
	      <td>$data[isi_pesan]</td>";
           ?>     
<td><center>
<a href="#" onclick="confirm_modal('modul/mod_admin/hapus_responden.php?&id_survey=<?php echo  $data['id_survey']; ?>');"><button class="btn btn-outline btn-danger btn-xs" title="Hapus"><i class="fa fa-trash"></i></button></a>
</center></td></tr>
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


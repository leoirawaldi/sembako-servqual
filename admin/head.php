<div class="navbar-custom">
                <div class="container">
                    <div id="navigation">
                        <!-- Navigation Menu-->
                    <ul class="navigation-menu">

                            <li class="has-submenu">
                                <a href="media.php"><i class="mdi mdi-home"></i>Home</a>
                            </li>
<?php if($akses=='2'){ ?> 
                         <li class="has-submenu">
                                <a href="?module=survey"><i class="mdi mdi-tooltip-edit"></i>Survey Kepuasan Pelanggan</a>
                            </li>
                            <li class="has-submenu">
                                <a href="?module=komentar"><i class="mdi mdi-message"></i>Komentar</a>
                            </li>
<?php } ?>
<?php if($akses=='1'){ ?>
                            
                            <li class="has-submenu">
                                <a href="?module=variabel"><i class=" mdi mdi-comment-question-outline"></i> Variabel</i></a>
                            </li>
                            <li class="has-submenu">
                                <a href="?module=dimensi"><i class=" mdi mdi-paperclip"></i> Dimensi</a>
                            </li>
                            <li class="has-submenu">
                                <a href="?module=hasil"><i class="mdi mdi-verified"></i>Analisis Servqual</a>
                            </li>
                            <li class="has-submenu">
                                <a href="#"><i class=" mdi mdi-format-align-justify"></i>Detail Nilai<i class='mdi mdi-chevron-double-down'></i></a>
                                <ul class="submenu">
                                   <li><a href="?module=kenyataan">Nilai Kinerja</a></li>
                                   <li><a href="?module=harapan">Nilai Harapan</a></li>
                                </ul>

                            <li class="has-submenu">
                                <a href="?module=responden"><i class="mdi mdi-account-card-details"></i>Responden</a>
                            </li>
                            
                            <li class="has-submenu">
                                <a href="?module=admin"><i class="mdi mdi-account-settings-variant"></i>Manajemen User</a>
                            </li>
<?php } ?>  
                        </ul>                    
                        <!-- End navigation menu -->
                    </div> <!-- end #navigation -->
                </div> <!-- end container -->
</div>
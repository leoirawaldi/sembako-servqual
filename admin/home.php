           <!-- Page-Title -->
           <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box">
                            <h4 class="page-title">Dashboard</h4>
                        </div>
                    </div>
                </div>
                <!-- end page title end breadcrumb -->


                <div class="row">
                    <div class="col-md-3 col-sm-6">
                        <div class="card-box widget-box-two widget-two-primary">
                            <i class="mdi mdi-account-convert widget-two-icon"></i>
                            <div class="wigdet-two-content">
                            <?php $r = mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM survey")); ?>
                                <p class="m-0 text-uppercase font-600 font-secondary text-overflow" title="Statistics">responden</p>
                                <h2><?php echo $r; ?> <small><i class="mdi mdi-arrow-up text-success"></i></small></h2>
                                <p class="text-muted m-0"><b>Total Responden</b></p>
                            </div>
                        </div>
                    </div><!-- end col -->

                    <div class="col-md-3 col-sm-6">
                        <div class="card-box widget-box-two widget-two-danger">
                            <i class="mdi mdi-cube-outline widget-two-icon"></i>
                            <div class="wigdet-two-content">
                            <?php $r1 = mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM dimensi")); ?>
                                <p class="m-0 text-uppercase font-600 font-secondary text-overflow" title="User Today">Dimensi</p>
                                <h2><?php echo $r1; ?>  <small><i class="mdi mdi-arrow-down text-danger"></i></small></h2>
                                <p class="text-muted m-0"><b>Total Dimensi</b></p>
                            </div>
                        </div>
                    </div><!-- end col -->

                    <div class="col-md-3 col-sm-6">
                        <div class="card-box widget-box-two widget-two-success">
                            <i class="mdi mdi-comment-check widget-two-icon"></i>
                            <div class="wigdet-two-content">
                            <?php $r2 = mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM variabel")); ?>
                                <p class="m-0 text-uppercase font-600 font-secondary text-overflow" title="User This Month">Variabel</p>
                                <h2><?php echo $r2; ?> <small><i class="mdi mdi-arrow-up text-success"></i></small></h2>
                                <p class="text-muted m-0"><b>Total Variabel</b></p>
                            </div>
                        </div>
                    </div><!-- end col -->

                    <div class="col-md-3 col-sm-6">
                        <div class="card-box widget-box-two widget-two-warning">
                            <i class="mdi mdi-calendar-plus widget-two-icon"></i>
                            <div class="wigdet-two-content">
<?php $r3 = mysqli_num_rows(mysqli_query($GLOBALS["___mysqli_ston"], "SELECT * FROM survey WHERE MONTH(dateSurvey)=MONTH(NOW())")); ?>
                                <p class="m-0 text-uppercase font-600 font-secondary text-overflow" title="Request Per Minute">Request Per Bulan</p>
                                <h2><?php echo $r3; ?> <small><i class="mdi mdi-arrow-down text-danger"></i></small></h2>
                                <p class="text-muted m-0"><b>Responden Bulan ini</b></p>
                            </div>
                        </div>
                    </div><!-- end col -->

                </div>
                <!-- end row -->

<?php include_once 'inc/head.php';  ?>
                
				<!-- CONTAINER -->
				<div class="app-content">
										    <!-- PAGE-HEADER -->
					<div class="page-header">
						<h4 class="page-title">List of Ongoing Shipment</h4>
						<ol class="breadcrumb">
							<li class="breadcrumb-item"><a href="#">Home</a></li>
							<li class="breadcrumb-item active" aria-current="page">Ongoing Shipping</li>
						</ol>
					</div>
					<!-- PAGE-HEADER END -->
										    <!-- ROW-1 OPEN -->
					<div class="row">
						
						<div class="col-sm-12 col-md-12">
							<div class="card">
								<div class="card-header">
									<h3 class="card-title">On Going Shipping Tracks on Site</h3>
								</div>
								






                                <div class="card-body">
									<ul class="list-group">
									<?php
										$ret=mysqli_query($db,"select * FROM tracking WHERE firststatus != 'Delivered'");
										$num=mysqli_num_rows($ret);
											if($num>0)
											{
										while ($row=mysqli_fetch_array($ret)) {

										?>

											
												
										<li class="list-group-item justify-content-between">
										Tracking ID:<b><?php echo $row['trackingid']; ?> </b>
                                      
                                        <span class="badgetext badge badge-warning badge-pill"><a href="editship.php?trx=<?php echo $row['id']; ?>">Edit</a></span>
                                        <span class="badgetext badge badge-success badge-pill"><a href="addinghistory.php?trx=<?php echo $row['trackingid']; ?>">Add History</a></span>
										</li>
 
         							

                                  		
																			
										<?php } } else{ ?>
										
										
                
                                            <h3 class="f-w-300 d-flex align-items-center m-b-0"><i class="feather icon-arrow-up text-c-green f-30 m-r-10"></i> Nothing to Show
                                            </h3>



										<?php } ?>
										
									</ul>
								</div>










							</div>
						</div><!-- COL END -->
					</div>
					<!-- ROW-5 CLOSED -->
				</div>
				<!-- CONTAINER CLOSED -->
			</div>
					

<?php include_once 'inc/footer.php'; ?>
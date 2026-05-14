<?php include_once 'inc/head.php'; ?>
                
				<!-- CONTAINER -->
				<div class="app-content">
							
					<!-- PAGE-HEADER -->
					<div class="page-header">
						<h4 class="page-title">Welcome to your Admin</h4>
						<ol class="breadcrumb">
							<li class="breadcrumb-item"><a href="#">Home</a></li>
							<li class="breadcrumb-item active" aria-current="page"> Dashboard</li>
						</ol>
					</div>
					<!-- PAGE-HEADER END -->
											<!-- ROW-1 -->
					<div class="row">
						<div class="col-sm-6 col-lg-6 col-xl-3">
							<div class="card">
								<div class="card-body iconfont text-left">
									<h6 class="mb-3">Total Deposit</h6>
									<h2 class="mb-1 text-dark display-4 font-weight-bold">
										
                  
										<?php
										$ret=mysqli_query($db,"select SUM(deposit_wallet) AS sum FROM users ");
										$num=mysqli_num_rows($ret);
											if($num>0)
											{
										while ($row=mysqli_fetch_array($ret)) {

										?>

                
                       
 
        								 $<?php echo $row['sum']; ?>
                                           


                                  		
																			
										<?php } } else{ ?>
										
										
                
                                            <h3 class="f-w-300 d-flex align-items-center m-b-0"><i class="feather icon-arrow-up text-c-green f-30 m-r-10"></i> 0
                                            </h3>



										<?php } ?>



										<span class="text-success fs-13 ml-2">(+)</span></h2>
									<p class="mb-3">Total Deposits on the Database</p>
									<div class="progress h-1 mb-2">
										<div class="progress-bar bg-primary w-40 " role="progressbar"></div>
									</div>
									<small class="mb-0  text-muted">Id Tracks<span class="float-right text-muted"></span></small>
								</div>
							</div>
						</div>
						<div class="col-sm-6 col-lg-6 col-xl-3">
							<div class="card">
								<div class="card-body iconfont text-left">
									<h6 class="mb-3">Total Withdrawals</h6>
									<h2 class="mb-1 text-dark display-4 font-weight-bold">
										
									
									
									
									<?php
										$ret=mysqli_query($db,"select SUM(amount) AS sum FROM withdrawals ");
										$num=mysqli_num_rows($ret);
											if($num>0)
											{
										while ($row=mysqli_fetch_array($ret)) {

										?>

                
                       
 
          							$<?php echo $row['sum']; ?>
                                           


                                  		
																			
										<?php } } else{ ?>
										
										
                
                                        
                                           
                                            <h3 class="f-w-300 d-flex align-items-center m-b-0"><i class="feather icon-arrow-up text-c-green f-30 m-r-10"></i> 0
                                            </h3>



										<?php } ?>


									
									
									
									
									
									
									
									
									<span class="text-success fs-13 ml-2">(*)</span></h2>
									<p class="mb-3">Total Withdrawals made</p>
									<div class="progress h-1 mb-2">
										<div class="progress-bar bg-secondary w-60 " role="progressbar"></div>
									</div>
									<small class="mb-0 text-muted">Out Going<span class="float-right text-muted"></span></small>
								</div>
							</div>
						</div>






						<div class="col-sm-6 col-lg-6 col-xl-3">
							<div class="card">
								<div class="card-body iconfont text-left">
									<h6 class="mb-3">Total Referral Commision</h6>
									<h2 class="mb-1 text-dark display-4 font-weight-bold">
										
									
									
									
									
									
									
									
									<?php
										$ret=mysqli_query($db,"select SUM(refbal) AS sum FROM users ");
										$num=mysqli_num_rows($ret);
											if($num>0)
											{
										while ($row=mysqli_fetch_array($ret)) {

										?>

                
                       
 
       									  $<?php echo $row['sum']; ?>
                                           


                                  		
																			
										<?php } } else{ ?>
										
										
                
                                        
											<h3 class="f-w-300 d-flex align-items-center m-b-0"><i class="feather icon-arrow-up text-c-green f-30 m-r-10"></i> 0
                                            </h3>
    


										<?php } ?>
										
									
									
									
									
									
									
									
									
									
									
									
									
									
									
									
									
									
									
									<span class="text-success fs-13 ml-2">(+)</span></h2>
									<p class="mb-3">Referral Commissioning</p>
									<div class="progress h-1 mb-2">
										<div class="progress-bar bg-danger w-30 " role="progressbar"></div>
									</div>
									<small class="mb-0 text-muted">Counting Referrals<span class="float-right text-muted"></span></small>
								</div>
							</div>
						</div>



						<div class="col-sm-6 col-lg-6 col-xl-3">
							<div class="card">
								<div class="card-body iconfont text-left">
									<h6 class="mb-3">Tracking Registered Users</h6>
									<h2 class="mb-1 text-dark display-4 font-weight-bold">
										
									
									

									<?php
										$ret=mysqli_query($db,"SELECT COUNT(id) AS user_count FROM users ");
										$num=mysqli_num_rows($ret);
											if($num>0)
											{
										while ($row=mysqli_fetch_array($ret)) {

										?>

                
                       
 
         								<?php echo $row['user_count']; ?>
                                        


                                  		
																			
										<?php } } else{ ?>
										
										
                
                                            <h3 class="f-w-300 d-flex align-items-center m-b-0"><i class="feather icon-arrow-up text-c-green f-30 m-r-10"></i> 0
                                            </h3>



										<?php } ?>
										


									
									
									
									<span class="text-success fs-13 ml-2">(+)</span></h2>
									<p class="mb-3">Registered Users </p>
									<div class="progress h-1 mb-2">
										<div class="progress-bar bg-warning w-50 " role="progressbar"></div>
									</div>
									<small class="mb-0 text-muted">Histories<span class="float-right text-muted"></span></small>
								</div>
							</div>
						</div>
					</div>
					<!-- ROW-1 END -->

					





					

					<!-- ROW-4 -->
					 <div class="row">
						<div class="col-md-12 col-xl-12 col-lg-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title">All Users</div>
								</div>
								<div class="">
									<div class="table-responsive">
										<table class="table table-hover card-table table-striped table-vcenter table-outline text-nowrap">
											<thead>
												<tr>
													<th scope="col">Email</th>
													<th scope="col"> Name</th>
													<th scope="col">Username</th>
													<th scope="col">Registered Date</th>
													<th scope="col">Main/ROI Balance</th>
													<th scope="col">Edit</th>
												</tr>
											</thead>
											<tbody>

												
									<?php
										$ret=mysqli_query($db,"select * FROM users LIMIT 2000 ");
										$num=mysqli_num_rows($ret);
											if($num>0)
											{
										while ($row=mysqli_fetch_array($ret)) {

										?>

												<tr>
													<td><?php echo $row['email']; ?></td>
													<td><?php echo $row['firstname']; ?> <?php echo $row['lastname']; ?></td>
													<td class="text-success"><?php echo $row['username']; ?></td>
													<td><?php echo date("F j, Y ", strtotime($row['created_at'])); ?></td>
													<td><a class="btn btn-sm btn-primary" > $<?php echo $row['interest_wallet']; ?> / $<?php echo $row['current_investment']; ?></a></td>
													<td><a class="btn btn-sm btn-secondary" href="edituser.php?email=<?php echo $row['email']; ?>"> Edit Account</a></td>
												</tr>
												
                       
 
         							

                                  		
																			
										<?php } } else{ ?>
										
										
                
                                            <h3 class="f-w-300 d-flex align-items-center m-b-0"><i class="feather icon-arrow-up text-c-green f-30 m-r-10"></i> Nothing to Show
                                            </h3>



										<?php } ?>
										
									
									


										
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>
					<!-- ROW-4 END -->

				</div>
				<!-- CONTAINER END -->
            </div>
		



<?php include_once 'inc/footer.php'; ?>
<?php include_once 'inc/head.php';  ?>
                
				<!-- CONTAINER -->
				<div class="app-content">
										    <!-- PAGE-HEADER -->
					<div class="page-header">
						<h4 class="page-title">List all Users</h4>
						<ol class="breadcrumb">
							<li class="breadcrumb-item"><a href="#">Home</a></li>
							<li class="breadcrumb-item active" aria-current="page">All Users</li>
						</ol>
					</div>
					<!-- PAGE-HEADER END -->
										    <!-- ROW-1 OPEN -->
					<div class="row">
						
						<div class="col-sm-12 col-md-12">
							<div class="card">
								<div class="card-header">
									<h3 class="card-title">List of Users on Site</h3>
								</div>
								






                                <div class="card-body">
								<table class="table table-hover card-table table-striped table-vcenter table-outline text-nowrap">
											<thead>
												<tr><th scope="col">Edit</th>
                                                    <th scope="col">Delete</th>
													<th scope="col">Email</th>
													<th scope="col"> Name</th>
													<th scope="col">Username</th>
													<th scope="col">Registered Date</th>
													<th scope="col">Main/ROI Balance</th>
													
												</tr>
											</thead>
											<tbody>

												
									<?php
										$ret=mysqli_query($db,"select * FROM users ORDER by id DESC LIMIT 2000 ");
										$num=mysqli_num_rows($ret);
											if($num>0)
											{
										while ($row=mysqli_fetch_array($ret)) {

										?>

												<tr>
                                                	<td><a class="btn btn-sm btn-secondary text-white" href="edituser.php?email=<?php echo $row['email']; ?>"> Edit Account</a></td>

													<td><a class="btn btn-sm btn-danger text-white" href="deluser.php?id=<?php echo $row['id']; ?>"> Delete Account</a></td>
												
													<td><?php echo $row['email']; ?>
													
													<br>    <?php echo $row['username']; ?> </td>
													<td><?php echo $row['firstname']; ?> <?php echo $row['lastname']; ?></td>
													<td class="text-success"><?php echo $row['username']; ?></td>
													<td><?php echo date("F j, Y ", strtotime($row['created_at'])); ?></td>
													<td><a class="btn btn-sm btn-primary text-white" > $<?php echo $row['interest_wallet']; ?> / $<?php echo $row['current_trading']; ?></a></td>
												</tr>
												
                       
 
         							

                                  		
																			
										<?php } } else{ ?>
										
										
                
                                            <h3 class="f-w-300 d-flex align-items-center m-b-0"><i class="feather icon-arrow-up text-c-green f-30 m-r-10"></i> Nothing to Show
                                            </h3>



										<?php } ?>
										
									
									


										
											</tbody>
										</table>
								</div>










							</div>
						</div><!-- COL END -->
					</div>
					<!-- ROW-5 CLOSED -->
				</div>
				<!-- CONTAINER CLOSED -->
			</div>
					

<?php include_once 'inc/footer.php'; ?>
    <?php
    include_once 'inc/head.php';
    ?>


    <!-- [ Main Content ] start -->
    <div class="app-content">
        <div class="pcoded-wrapper">
            <div class="pcoded-content">
                <div class="pcoded-inner-content">
                    <!-- [ breadcrumb ] start -->
  <!--[ Recent Users ] start-->
  <div class="col-xl-12 col-md-12">

      
  <?php if (isset($_SESSION['message'])): ?>
	<div class="msg">
		<?php 
			echo $_SESSION['message']; 
			unset($_SESSION['message']);
		?>
	</div>
<?php endif ?>
                                    <div class="card Recent-Users">
                                        <div class="card-header">
                                            <h5>Pending Withdrawal from Users on Site</h5>
                                        </div>
                                        <div class="card-block px-0 py-6">
                                            <div class="table-responsive">
                                                <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th></th>
                                                        <th>Username</th>
                                                        
                                                        <th>Amount Withdrawing</th>
                                                        
                                                        <th>Created Date</th>
                                                        <th>Action</th>
                                                        <th class="text-right"></th>
                                                    </tr>
                                                </thead>   
                                                
                                                <tbody>
                                                       
                                                          
<?php
$ret=mysqli_query($db,"SELECT * FROM withdrawals  WHERE  withdrawals.status='Pending'  ORDER BY withdrawals.id DESC 
LIMIT 100");
$num=mysqli_num_rows($ret);
	if($num>0)
	{
while ($row=mysqli_fetch_array($ret)) {

?>
 <tr class="unread">
      <td> </td>
            <td>
                <h6 class="mb-1"><?php echo $row['username']; ?></h6>
                <p class="m-0"><?php echo $row['email']; ?></p>
            </td>
            <td>
                
                <p class="m-0">$<?php echo $row['amount']; ?></p>
                <h6 class="m-1"><?php echo $row['address']; ?></h6>
            </td>
            <td>
                <h6 class="text-muted"><?php echo date("F j, Y ", strtotime($row['created_at'])); ?></h6>
            </td>
            <td><a href="delwith.php?trx=<?php echo $row['trx']; ?>&username=<?php echo $row['username']; ?>&email=<?php echo $row['email']; ?>&amount=<?php echo $row['amount']; ?>&selectedwallet=<?php echo $row['method_id'] ;?>" class="btn btn-primary theme-bg2 text-white f-12">Reject</a>
            <a href="editwith.php?trx=<?php echo $row['trx']; ?>" class="btn btn-secondary theme-bg text-white f-12">Approve</a></td>
        </tr>



<?php } } else{ ?>

  <tr>
 <td colspan="5" align="center"><div class="alert alert-info">No transactions found</div></td>
</tr>



<?php } ?>




                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--[ Recent Users ] end-->



<?php
include_once 'inc/footer.php';
?>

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
                                            <h5>Login Histories</h5>
                                        </div>
                                        <div class="card-block px-0 py-6">
                                            <div class="table-responsive">
                                                <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th></th>
                                                        <th>Username</th>
                                                        
                                                        <th>DEVICE AND IP</th>
                                                        
                                                        <th> Date</th>
                                                        <th>Action</th>
                                                        <th class="text-right"></th>
                                                    </tr>
                                                </thead>   
                                                
                                                <tbody>
                                                       
                          
<?php
$ret=mysqli_query($db,"SELECT * FROM login_history   ORDER BY login_history.id DESC 
LIMIT 1000");

$counter = 1;

$num=mysqli_num_rows($ret);
	if($num>0)
	{
while ($row=mysqli_fetch_array($ret)) {

?>
 <tr class="unread">
      <td><?php echo $counter++; ?> </td>
            <td>
                <h6 class="mb-1"><?php echo $row['browser']; ?></h6>
                <p class="m-0"><?php echo $row['username']; ?></p>
            </td>
            <td>
                
                <p class="m-0"><?php echo $row['device']; ?> <?php echo $row['ip']; ?></p>
            </td>
            <td>
                <h6 class="text-muted"><?php echo $row['login_time']; ?></h6>
            </td>
            <td><a href="dellogin.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary text-white f-12">Delete</a>
          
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

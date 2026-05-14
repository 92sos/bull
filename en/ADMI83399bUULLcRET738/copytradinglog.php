<?php
                                    include_once 'inc/head.php';
                                    ?>


  <!-- CONTAINER -->
				<div class="app-content">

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
                                            <h5>Copy Trading Logs</h5>
                                        </div>
                                        <div class="card-block px-0 py-6">
                                            <div class="table-responsive">
                                                <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th></th>
                                                        <th></th>
                                                        <th>Email/Channel</th>
                                                        
                                                        <th>Amount Traded</th>


                                                        <th>Options</th>



                                                        <th>HASH</th>
                                                        
                                                         
                                                          
                                                          
                                                        
                                                        <th>Created Date</th>
                                                        
                                                        <th>Status</th>


                                                       
                                                     
                                                    </tr>
                                                </thead>   
                                                
                                                <tbody>
                                                       
                                                          
<?php
$ret=mysqli_query($db,"SELECT * FROM tradelogcl ORDER BY tradelogcl.id DESC 
LIMIT 1000");
$num=mysqli_num_rows($ret);
	if($num>0)
	{
while ($row=mysqli_fetch_array($ret)) {

?>
 <tr class="unread">
   



      <td><a href="closewontrade.php?id=<?php echo $row['id']; ?>&username=<?php echo $row['username']; ?>&amount=<?php echo $row['amount']; ?>" class="label btn btn-primary text-green f-12">Won Trade</a>
            </td>
            
            <td><a href="closelosttrade.php?id=<?php echo $row['id']; ?>&username=<?php echo $row['username']; ?>&amount=<?php echo $row['amount']; ?>" class="label btn btn-primary text-red f-12">Lost Trade</a>
            </td>


            <td>
                <h6 class="mb-1"><?php echo $row['email']; ?></h6>
                <p class="m-0"><?php echo $row['channel_id']; ?></p>
            </td>
            <td>
                
                <p class="m-0">$<?php echo $row['amount']; ?>  </p>
            </td>


             <td>
                
                <p class="m-0">$<?php echo $row['options']; ?>   </p>
            </td>


             <td>
                
                <p class="m-0">CT-<?php echo $row['trade_trx']; ?>  </p>
            </td>


            <td>
                <h6 class="text-muted"><?php echo date("F j, Y ", strtotime($row['created_at'])); ?></h6>
            </td>
            
              <td>
                <h6 class="text-muted"><?php echo $row['trade_status']; ?></h6>
            </td>
            
            
            
             
            
        </tr>



<?php } } else{ ?>

  <tr>
 <td colspan="3" align="center"><div class="alert alert-info">No transactions found</div></td>
</tr>
<tr><td colspan="3">&nbsp;</td>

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

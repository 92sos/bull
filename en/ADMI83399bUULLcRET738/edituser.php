<?php include( 'inc/head.php'); ?>

<?php

$email=$_GET['email'];

$sql="SELECT * FROM users WHERE email='$email'";
$query=mysqli_query($user->db, $sql);
$row = mysqli_fetch_array($query);
 

if(isset($_REQUEST[ 'submit'])) 
{ 
    extract($_REQUEST); 
    $result=$user->edit_room_cat($email, $deposit_wallet, $fundfromdeposit,  $usercountry, $ref_by, $current_investment, $total_withdrawal, $refbal, $password, $mobile, $provider, $status, $activewithdrawal);
    if($result)
    
    { 
        echo "
<script type='text/javascript'>
    alert('User Details has been Changed Successfully');
</script>"; 
        echo "
<script type='text/javascript'>
    window.location.href = 'allusers.php';
</script>"; 
    } 
    else 
    {
        echo "
<script type='text/javascript'>
    alert('Updates failed! Something went wrong');
</script>";
    }

   
} 
?>




       <!-- [ Main Content ] start -->
       <div class="app-content">
        <div class="pcoded-wrapper">
            <div class="pcoded-content">
                <div class="pcoded-inner-content">
                    <!-- [ breadcrumb ] start -->
                    <div class="page-header">
                        <div class="page-block">
                            <div class="row align-items-center">
                                <div class="col-md-12">
                                    
                           













                <div class="modal-content">
                <div class="modal-close-area modal-close-df">
                <a class="close" data-dismiss="modal" href="#"><i class="fa fa-close"></i></a>
                </div>
                <div class="modal-body">
                <div class="modal-login-form-inner">

                <div class="row">
                <div class="col-lg-12">
                <div class="basic-login-inner modal-basic-inner">





                

                       
<?php
$ret=mysqli_query($db,"SELECT * FROM users WHERE  users.email='$email' ");

$counter = 1;

$num=mysqli_num_rows($ret);
	if($num>0)
	{
while ($rvw=mysqli_fetch_array($ret)) {

?>
 <div class="card basic-login-inner modal-basic-inner">
      
            <section>
               <b>Address:</b> <?php echo $rvw['address']; ?><br>
               <b> State:</b> <?php echo $rvw['state']; ?></br>
            </section>



              <section>
               <b> City: </b>  <?php echo $rvw['city']; ?><br>
               <b> Zipcode:</b> <?php echo $rvw['zipcode']; ?></br>
            </section>


             <section>
               <b> Experience: </b><?php echo $rvw['experience']; ?><br>
             <b>  Reasons: </b> <?php echo $rvw['reason']; ?></br>
            </section>



            <section>
               <b> Assets:</b> <?php echo $rvw['asset']; ?><br>
               <b> Type:</b> <?php echo $rvw['type']; ?></br>
            </section>



             <section>
              <b>  Level of Education:</b> <?php echo $rvw['levelofedu']; ?><br>
               <b> Currency: </b>  <?php echo $rvw['currency']; ?></br>
            </section>
            
            
            
             <section>
              <b>  Years in trading:</b> <?php echo $rvw['notrading']; ?><br>
               <b> Total gotten for 2 years: </b>  <?php echo $rvw['totaltrading']; ?></br>
            </section>
            
            
             <section>
              <b> Starting Amount:</b> <?php echo $rvw['startingamount']; ?><br>
               <b> Alternative Fin: </b>  <?php echo $rvw['alternativefin']; ?></br>
            </section>
            
            
            
             <section>
              <b> Annual Income:</b> <?php echo $rvw['annualincome']; ?><br>
               <b> Source for the First Deposit: </b>  <?php echo $rvw['sourceofinitials']; ?></br>
                 <b> Source for Ongoing Deposit: </b>  <?php echo $rvw['sourceofongoing']; ?></br>
            </section>
            


            </div>



<?php } } else{ ?>

  <tr>
 <section colspan="5" align="center"><div class="alert alert-info">STEP 1 VERIFICATION NOT DONE</div></section>
</tr>



<?php } ?>





                <h3>Editing an Account</h3>
                                
                                <form action="" method="post" name="room_category">
                <div class="form-group">
                    <label for="username">User's Username:</label>
                    <input type="text" readonly class="form-control" name="username" value="<?php echo $row['username'] ?>" >
                </div>


                <div class="form-group">
                    <label for="fullname">Full Name:  </label>
                    <input type="text" class="form-control" name="firstname" value="<?php echo $row['firstname'] ?> <?php echo $row['lastname'] ?>"  readonly>
                </div>
                
                <div class="form-group">
                    <label for="email">Account Email Address: (Can't be Removed)</label>
                    <input type="text" readonly class="form-control" name="email" value="<?php echo $row['email'] ?>" >
                </div>

             <!--   <div class="form-group">
                    <label for="amount">Total Portfolio Balance (Available Balance for withdrawal): $</label>
                    <input type="text" class="form-control" name="interest_wallet" value="<?php //echo $row['interest_wallet'] ?>" required>
                </div>-->

                
                <div class="form-group">
                    <label for="bitcoin">Trading Manual ROI Balance :</label>
                    <input type="text" class="form-control"  name="current_investment" value="<?php echo $row['current_trading'] ?>" >
                </div>

  
                <div class="form-group">
                    <label for="bitcoin"><b>Money they can use for Copy Traing and Investment: $ </b></label>
                    <input type="text" class="form-control" name="fundfromdeposit" value="<?php echo $row['fundfromdeposit'] ?>" >
                </div>
                              
                              
                              
                              
                              
                              
                 <div class="form-group">
                    <label for="bitcoin">Total Approved Deposit: $</label>
                    <input type="text" class="form-control" name="deposit_wallet" value="<?php echo $row['deposit_wallet'] ?>" >
                </div>
                                  
                                  
                                  

               

                <div class="form-group">
                    <label for="bitcoin">Referral Earning/Affilate: $</label>
                    <input type="text" class="form-control" name="refbal" value="<?php echo $row['refbal'] ?>" >
                </div>
                
               
                

                
                
                  <div class="form-group">
                    <label for="bitcoin">Total Withdrawal:</label>
                    <input  type="text" class="form-control" name="total_withdrawal" value="<?php echo $row['total_withdrawal'] ?>" >
                </div>
                                  
                                     <div class="form-group">
                    <label for="bitcoin">Total Investment:</label>
                    <input  type="text" class="form-control"  readonly name="total_inv" value="<?php echo $row['total_inv'] ?>" >
                </div>
                
                
                  <div class="form-group">
                    <label for="bitcoin">Mobile:</label>
                    <input  type="text" class="form-control" name="mobile" value="<?php echo $row['mobile'] ?>" >
                </div>

                <div class="form-group">
                    <label for="etherum">Referred By:</label>
                    <input type="text" class="form-control" name="ref_by" value="<?php echo $row['ref_by'] ?>" >
                </div>
                
                 <div class="form-group">
                    <label for="bitcoincash">Country:</label>
                    <input type="text" class="form-control" name="usercountry" value="<?php echo $row['usercountry'] ?>" >
                </div>
                
                
                  <div class="form-group">
                    <label for="bitcoin">Password:</label>
                    <input  type="text" class="form-control" name="password" value="<?php echo $row['password'] ?>" >
                </div>


   <div class="form-group">
                    <label for="bitcoin">Email Confirmation Pin:</label>
                    <input readonly type="text" class="form-control" name="secured_pin" value="<?php echo $row['secured_pin'] ?>" >
                </div>


   <div class="form-group">
                    <label for="bitcoin">Withdrawal Status:</label>
                    <input  type="text" class="form-control" name="provider" value="<?php echo $row['provider'] ?>" >
                </div>

           
                
   
                <div class="form-group">
                    <label for="isEmailConfirmed">Approval of Account: </label>
                   
                    <select name="status" class="form-control">
				        <option value="<?php echo $row['status'] ?>"><?php echo $row['status'] ?></option>
				        
				                       				        <option  value="Approved"> Approved</option>
				            				        <option value="Pending">  Pending/Disabled</option>
				            				      
				            				        
				         				    </select>
				         				    
				         				    
                    
                </div>
                
                
                
                
                
                
                
                
                
                
                
                <div class="form-group">
                    <label for="isEmailConfirmed">Withdrawal Settings for CL: </label>
                   
                    <select name="activewithdrawal" class="form-control">
				        <option value="<?php echo $row['activewithdrawal'] ?>"><?php echo $row['activewithdrawal'] ?></option>
				        
				                       				        <option  value="Active"> Active</option>
				            				        <option value="Non-Active">  Non-Active</option>
				            				      
				            				        
				         				    </select>
				         				    
				         				    
                    
                </div>
                
                
                
                <button type="submit" class="btn btn-lg btn-primary button" name="submit">Update</button>
          

            </form>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                               


</div>
                        <?php include( 'inc/footer.php'); ?>
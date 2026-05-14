 <link rel="stylesheet" type="text/css" href="./assets/depo/main.css">
    <link rel="stylesheet" type="text/css" href="./assets/depo/utility.css">




<div class="flex-fill overflow-y-lg-auto scrollbar bg-body rounded-top-4 rounded-top-start-lg-4 rounded-top-end-lg-0 border-top border-lg shadow-2">
   
        <?php
            //and kyc.status='CONFIRMED'
										$ret=mysqli_query($db,"select * from kyc where email='".$userDetail['email']."' and kyc.status != 'REJECTED'  ORDER BY id DESC 
										LIMIT 1");
										$num=mysqli_num_rows($ret);
											if($num>0)
											{
										while ($row=mysqli_fetch_array($ret)) {

										?>



  

              <?php } } else{ ?>

 <div class="alert alert-info text-center text-sm" role="alert" style="border-radius: 0px; border-color: transparent;">
      Your account has a pending KYC.
      <a href="">Click to start KYC</a>
    </div>

              
              
 <?php } ?>
       

   
<main class="container-fluid px-3 py-5 p-lg-6 p-xxl-8">
 

  
    
    <div class="row mb-8">
      <div class="col-xl-3 col-lg-4 col-md-12 col-12">
          
          
          
          
         


 <div class="mb-4 mb-lg-0">
          <h4 class="mb-1">KYC Verification</h4>
          <p class="mb-0 fs-5 text-muted">KYC Compliance System Software</p>
        </div>



      </div>

      <div class="col-xl-9 col-lg-8 col-md-12 col-12">
        <!-- card -->
        <div class="cardx">
          <!-- card body -->
          <div class="card-body">
            <div class=" mb-6">
              <h4 class="mb-1">Documents Upload</h4>
              <hr>
            </div>

            <!-- col -->


            



  <?php if ($msg != '') { ?>
                  <div id="login-alert" style="color:green;" class="alert alert-green col-sm-12"><h2><?php echo $msg; ?></h2></div> <br><hr>                           
        <?php } ?>
      





                 <?php
            //and kyc.status='CONFIRMED'
										$ret=mysqli_query($db,"select * from kyc where email='".$userDetail['email']."' and kyc.status != 'REJECTED'  ORDER BY id DESC 
										LIMIT 1");
										$num=mysqli_num_rows($ret);
											if($num>0)
											{
										while ($row=mysqli_fetch_array($ret)) {

										?>






                  <div id="login-alert" style="background-color:green;" class="alert alert-green col-sm-12"><h2 style="color:white;" ><?php echo $row['status']; ?> KYC REQUEST</h2> While it’s being processed you can head back to the homepage <a style="color:white;" href="./index">Click here to head back homepage</a>
                  
                  
                  
                  
                  <p> The verification process can take a 5 minutes to 24 hours, and you will be notified once your account is verified. You can also follow your verification status on the platform.
Verified accounts have a green tick next to the username on the user's profile.
platform.<br><br>
Our team will go over your documents and update your verification status, so there's no need to open a Customer Service ticket inquiring about your verification process. In the event that your documents are rejected, we will send you an email with a clear explanation of what you need to provide. </p>
                  </div> 

              <?php } } else{ ?>




            <form method="post" class=" mb-3" enctype="multipart/form-data">
             Government Approved ID  
             
             <div class="row mb-8">
                <div class="col-md-3 mb-3 mb-md-0">
                  <!-- heading -->
                  <h5 class="mb-0">Front</h5>
                </div>
                <div class="col-md-9">
                  <!-- dropzone input -->
                  <div>
                    <input type="file" accept="image/x-png,image/jpeg" name="blog_image" class="form-control form-sm" name="govtId" id="newEmailAddress" required="">
                  </div>
                </div>
              </div>

              <div class="row mb-8">
                <div class="col-md-3 mb-3 mb-md-0">
                  <!-- heading -->
                  <h5 class="mb-0"> Back</h5>
                </div>
                <div class="col-md-9">
                  <!-- dropzone input -->
                  <div>
                    <input type="file" accept="image/x-png,image/jpeg" name="blog_image2" class="form-control" name="idVerifications" id="newEmailAddress" required="">
                  </div>
                </div>
              </div>

              <div class="offset-md-4 col-md-8 mt-4">
                <button type="submit" name="kyc" class="btn btn-primary btn-sm"> Upload
                    Documents</button>
                   
              </div>
            </form>

            
              <?php } ?>

          </div>
        </div>

      </div>
    </div>
    </main>
    
    </div>
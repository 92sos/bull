 <link rel="stylesheet" type="text/css" href="./assets/depo/main.css">
    <link rel="stylesheet" type="text/css" href="./assets/depo/utility.css">

<?php $tid= $_GET['tid']; ?>

<et-wallet-db _nghost-ng-c294345265="" class="ng-star-inserted">
    <main _ngcontent-ng-c294345265="" class="ng-star-inserted"><et-wallet-db-balance _ngcontent-ng-c294345265="" _nghost-ng-c2236450077="" automation-id="automation-et-wallet-db-balance" class="ng-star-inserted">

<div class="flex-fill overflow-y-lg-auto scrollbar bg-body rounded-top-4 rounded-top-start-lg-4 rounded-top-end-lg-0 border-top border-lg shadow-2">
<main class="container-fluid px-3 py-5 p-lg-6 p-xxl-8">
  <div class="mb-6 mb-xl-10">
    <div class="row g-3 align-items-center">
      <div class="col">
        <h1 class="ls-tight">Wallet</h1>
      </div>
      <!-- <div class="col">
        <div class="hstack gap-2 justify-content-end"><button type="button" class="btn btn-sm btn-square btn-neutral rounded-circle d-xxl-none" data-bs-toggle="offcanvas" data-bs-target="#responsiveOffcanvas" aria-controls="responsiveOffcanvas"><i class="bi bi-three-dots"></i></button> <button type="button" class="btn btn-sm btn-neutral d-none d-sm-inline-flex" data-bs-target="#depositLiquidityModal" data-bs-toggle="modal"><span class="pe-2"><i class="bi bi-plus-circle"></i> </span><span>Liquidity</span></button> <a href="page-overview.html" class="btn d-inline-flex btn-sm btn-dark"><span>Trade</span></a></div>
      </div> -->
    </div>
  </div>

    <div class="row justify-content-center">
      <div class="col-lg-12 col-md-8 col-12">
          <!-- Card -->
          <div class="cardx" id="invoice">
            <!-- Card body -->
            <div class="card-body">
              <div class="d-flex justify-content-center mb-6">
                <div class="text-center">
                  <!-- Img -->
                  <img src="./assets/logo.png" alt="" class="mb-4" style="width: 100px;">
                  <h4 class="mb-0"><?php echo $sitename; ?></h4>
                  <small>DEPOSIT ID: #<?php echo $shorthand; ?>-<?php echo $tokenx; ?></small>
                </div>
              </div>
              <!-- Row -->
              <div class="row">
                <div class="col-md-6 col-12">
                  <span class="fs-6">Deposit From</span>
                  <h5 class="mb-3"><?php echo $userDetail['firstname']; ?> <?php echo $userDetail['lastname']; ?></h5>
                  <p class="text-sm"><?php echo $userDetail['username']; ?> <br> <?php echo $userDetail['mobile']; ?> <br><?php echo $userDetail['usercountry']; ?></p>
                </div>
                <div class="col-md-6 col-12 text-end">
                  <span class="fs-6">Deposit To</span>
                  <h5 class="mb-3"><?php echo $sitename; ?></h5>
                  <p class="text-sm"><?php echo $email_from; ?> <br> <?php echo $cur_sym; ?> </p>
                </div>
              </div>
              <!-- Row -->
              <div class="row mb-5">
                <div class="col">
                  <span class="fs-6">DEPOSIT ID</span>
                  <h6 class="mb-0 text-sm">#<?php echo $shorthand; ?>-<?php echo $tokenx; ?></h6>
                </div>
                <div class="col text-end">
                  <span class="fs-6">Date</span>
                  <h6 class="mb-0 text-sm"><?php $t=time(); 
                    echo(date("F j, Y",$t));?> 
                    </h6>
                </div>
              </div>

              <div class="row mb-5">
                <div class="col">
                  <span class="fs-6">DEPOSIT STATUS</span>
                  <h6 class="mb-0">
                    <span class="badge rounded-pill bg-warning text-sm">PENDING</span>                  </h6>
                </div>

                <div class="col text-end">
                  <span class="fs-6">Payment Method</span>
                  <h6 class="mb-0 text-sm"><?php echo $_GET['tid']; ?></h6>
                </div>
              </div>

               <div class="col text-end">
                  <span class="fs-6">Amount to Pay</span>
                  <h6 class="mb-0 text-sm"><?php echo number_format($_GET['amount'], 2); ?></h6>
                </div>
              </div>







               <div class="table-responsive mb-12">
                <table class="table mb-0 text-nowrap table-borderless">
                  <thead class="table-light">
                    <tr>
                      <th scope="col">Item</th>
                      <!-- <th scope="col"></th> -->
                      <th scope="col">Unit Price</th>
                      <th scope="col">Amount</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr class="text-dark">
                      <td>Account Funding</td>
                      <!-- <td>BTC</td> -->
                      <td>$<?php echo number_format($_GET['amount'], 2); ?></td>
                      <td>$<?php echo number_format($_GET['amount'], 2); ?></td>
                    </tr>
                  </tbody>
                  <tfoot>
                    <tr class="text-dark">
                      <td colspan="1"></td>
                      <td colspan="1" class="pb-0">Total</td>
                      <td class="pb-0">$<?php echo number_format($_GET['amount'], 2); ?></td>
                    </tr>
                    <!-- <tr class="text-dark">
                      <td colspan="2"></td>
                      <td colspan="1" class="py-0">Net Amount</td>
                      <td class="py-0">$37.00</td>
                    </tr>
                    <tr class="text-dark">
                      <td colspan="2"></td>
                      <td colspan="1" class="pt-0">Tax*</td>
                      <td class="pt-0">$2.00</td>
                    </tr> -->
                    <tr class="text-dark">
                      <td colspan="1"></td>
                      <td colspan="1" class="border-top py-1 fw-bold">Grand Total</td>
                      <td class="border-top py-1 fw-bold">$<?php echo number_format($_GET['amount'], 2); ?></td>
                    </tr>
                  </tfoot>
                </table>
              </div>

              <div class="row justify-content-center mb-5">
                  <div class="col text-center">

                   
                      <div>
                      

                      </div> 
                  </div>
              </div>
              <!-- Table -->
              <div class="row pt-5 justify-content-center">
                <div class="col text-center">
                  <label class="text-sm mb-3">Please make payment to the <?php if ($tid == 'USDT')
                   echo  "USDT ERC-20";
                    if ($tid == 'ETH') 
                      echo  "Etherum";
                      if ($tid == 'BTC') 
                        echo "Bitcoin";
                        
                        if ($tid == 'SOL') 
                        echo "Solana";
                        
                        if ($tid == 'LTC') 
                        echo "Lite Coin";
                        
                        if ($tid == 'DOGE') 
                        echo "DOGE";
                        
                        if ($tid == 'TRON') 
                        echo "TRON";

                        if ($tid == 'USDT_TRC') 
                        echo "USDT TRC 20";

                    ?> wallet address below</label>
                  <div class="input-group input-group-inline">
                    <input type="text" class="form-control" id="BTC" readonly value="<?php if ($tid == 'USDT')
                   echo  "$usdtwallet";
                    if ($tid == 'ETH') 
                      echo  "$etherumwallet";
                      if ($tid == 'BTC') 
                        echo "$bitcoinwallet";

                     if ($tid == 'SOL') 
                        echo "$solwallet";
                        
                        if ($tid == 'LTC') 
                        echo "$ltcwallet";
                        
                        if ($tid == 'DOGE') 
                        echo "$dogewallet";
                        
                        if ($tid == 'TRON') 
                        echo "$tronwallet";
                       
                        if ($tid == 'USDT_TRC') 
                        echo "$usdttrcwallet";

                    ?>">
                    <span class="input-group-text"><i class="bi bi-clipboard" onclick="myFunction('BTC');"></i></span>
                       <button class="btn btn-info margin-top-10 delete_desc text-white" onclick="myFunctioncopy(&#39;BTC&#39;)" type="button">Copy Address</button></span>
                            
                  </div>
                </div>
              </div>
<hr>
             <div class="col-md-12 pt-3 text-center">
                  <p class=" mb-2 text-sm">I have made payment? </p>
                                   
                                   
                                    <div class="form-group">
          <label>Choose file</label>
          <input class="form-control" accept="image/*, application/pdf" name="blog_image" required="" type="file">
        </div>
      </div><br>
                                   
                                    <form class="modal-content" method="post" enctype="multipart/form-data" action="">
                                   
                                   
                                   
                                   
                                   <input name="amount" value="<?php echo $_GET['amount']; ?>" type="hidden">
                                   
                                     <input name="tid" value="<?php echo $_GET['tid']; ?>" type="hidden">
                                     
                                     
                                      <button type="submit" name="tidfile" data-bs-toggle="modal" class="btn btn-sm btn-warning waves-effect waves-light me-1">Upload Payment Proof</a>
                                      
                                      
                             </form>            
                    </div>
              </div>








<div id="upload_proof" data-bs-backdrop="static" data-bs-keyboard="false" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" method="post" enctype="multipart/form-data" action="">
      <div class="modal-header">
        <h5 class="modal-title mt-0" id="myModalLabel">I have made payment</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

      <div class="form-group">
          <label>Transaction Hash</label>
          <input class="form-control" name="hash" required type="text" placeholder="Your Transcation ID">
        </div><br> 
        
        
        <div class="form-group">
          <label>Choose file</label>
          <input class="form-control" accept="image/*, application/pdf" name="proof" required="" type="file">
        </div>
      </div><br>
      
      
      <div class="modal-footer">
        <span class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Close</span>
        <button type="submit" class="btn btn-primary waves-effect waves-light">Upload Now</button>
      </div>

    </form>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>






              <hr>

              <div class="row pt-3">
                <div class="col-md-12 alert alert-info text-sm" role="alert" style="font-weight: bold; margin-top: 15px;">
                  Note: To Invest, Please copy and paste the <?php if ($tid == 'USDT')
                   echo  "USDT ERC-20";
                    if ($tid == 'ETH') 
                      echo  "Etherum";
                      if ($tid == 'BTC') 
                        echo "Bitcoin";
                        
                        if ($tid == 'SOL') 
                        echo "Solana";
                        
                        if ($tid == 'LTC') 
                        echo "Lite Coin";
                        
                        if ($tid == 'DOGE') 
                        echo "DOGE";
                        
                        if ($tid == 'TRON') 
                        echo "TRON";

                        if ($tid == 'USDT_TRC') 
                        echo "USDT TRC 20";

                    ?> wallet address above to make your deposit.
                  After sending your <?php if ($tid == 'USDT')
                   echo  "USDT ERC-20";
                    if ($tid == 'ETH') 
                      echo  "Etherum";
                      if ($tid == 'BTC') 
                        echo "Bitcoin";
                        
                        if ($tid == 'SOL') 
                        echo "Solana";
                        
                        if ($tid == 'LTC') 
                        echo "Lite Coin";
                        
                        if ($tid == 'DOGE') 
                        echo "DOGE";
                        
                        if ($tid == 'TRON') 
                        echo "TRON";

                        if ($tid == 'USDT_TRC') 
                        echo "USDT TRC 20";

                    ?> to the address your deposit will be automatically added to your account after three confirmation from Blockchain network.
                  Please send us a copy of your payment receipt to <a class="text-danger" href="mailto:<?php echo $email_from; ?>"><?php echo $email_from; ?></a> for quick payment confirmation of payment.
                </div>
              </div>

            </div>
          </div>
        </div>
    </div>
</main></div>



<script>
function myFunctioncopy(id) {
  /* Get the text field */
  var copyText = document.getElementById("BTC");

  /* Select the text field */
  copyText.select();
  copyText.setSelectionRange(0, 99999); /*For mobile devices*/

  /* Copy the text inside the text field */
  document.execCommand("copy");

  /* Alert the copied text */
  alert("Copied the address: " + copyText.value);
}
</script>

  </div></div></div>

 

<div class="cdk-overlay-container" style="overflow:scroll;">
    <div class="cdk-overlay-backdrop cdk-overlay-dark-backdrop cdk-overlay-backdrop-showing"></div>
    <div class="cdk-global-overlay-wrapper" dir="ltr" style="justify-content: center; align-items: center;">
        <div id="cdk-overlay-0" class="cdk-overlay-pane" style="max-width: 100vw; position: static;"><et-dialog-container tabindex="-1" class="dialog-container ng-tns-c1415986070-8 ng-trigger ng-trigger-dialogContainer ng-star-inserted" _nghost-ng-c1415986070="" style="transform: none;"><et-withdraw _nghost-ng-c3209180284="" class="ng-star-inserted" style=""><et-withdraw-header _ngcontent-ng-c3209180284="" _nghost-ng-c2967672812="" class="ng-star-inserted" style="">
                        <div _ngcontent-ng-c2967672812="" class="header et-font-xl header-right">
                            <div _ngcontent-ng-c2967672812="" class="dialog-title">
                                <div _ngcontent-ng-c2967672812="" class="title-and-back"><!----><span _ngcontent-ng-c2967672812="">Withdrawal</span></div><a _ngcontent-ng-c2967672812="" automation-id="icon-close" class="icon-close-rounded-corners et-color-dark-grey"></a>
                            </div>
                            <div _ngcontent-ng-c2967672812="" class="subtitle">
                                <p _ngcontent-ng-c2967672812="" class="withdraw-title et-font-s"> </p>
                            </div>
                        </div>
                        
                        
                        
                        
                        <?php  if ( $userDetail["activewithdrawal"] != 'Active')  {
                            
                       
        echo "
<script type='text/javascript'>
    window.location.href = 'wallet_connect?s=success&ready=read';
</script>"; 


            //header("Location: wallet_connect");
            exit(); // Make sure to exit after redirection
        } ?>
                    </et-withdraw-header><!----><!----><!----><!----><!---->
                    
                    <et-withdraw-amount _ngcontent-ng-c3209180284="" class="withdraw-v2-style ng-star-inserted" _nghost-ng-c4198248727="" style="overflow:scroll;">
                        <div _ngcontent-ng-c4198248727="" class="withdraw-wrap ng-untouched ng-pristine ng-invalid ng-star-inserted">
                            <div _ngcontent-ng-c4198248727="" class="withdraw-form"><!----><!---->
                                <div _ngcontent-ng-c4198248727="" id="amount-disclaimer" class="message ng-star-inserted"><span _ngcontent-ng-c4198248727="" class="ets-info ng-star-inserted">Withdrawals are processed within 5 minute to 24 hours depending on the transcation congestions or blockchain confirmation delays. </span><!----><!----></div><!---->
                                <div _ngcontent-ng-c4198248727="" class="withdraw-margin-wrapper">
                                    <div _ngcontent-ng-c4198248727="" class="withdraw-row withdraw-balance">
                                        <div _ngcontent-ng-c4198248727="" class="withdraw-row-title et-color-background">
                                            <div _ngcontent-ng-c4198248727="" class="balance et-font-s">Available to withdraw</div>
                                            <div _ngcontent-ng-c4198248727="" automation-id="balance-details" class="et-icon-question-circle et-font-xl"></div>
                                        </div>
                                        <div _ngcontent-ng-c4198248727="" automation-id="withdraw-amount-balance" class="withdraw-amount et-font-m">$<?php echo  number_format($userDetail['current_trading'], 2);  ?></div>
                                    </div>
                                </div>
                            </div><!---->
                        </div><!---->
                        <div _ngcontent-ng-c4198248727="" class="withdraw-footer single-button">

                        
<form method="POST" action="">
                                       
  <?php if ($msg != '') { ?>
                                              <div id="login-alert" style="color:red;" class="alert alert-info"><h2 class="text-primary text-underline"><?php echo $msg; ?></h2></div> <br><hr>                           
                                        <?php } ?>
                                        
                                        
                                       <div>
                                          
                                           <div class="input-group mb-3">





                                           <label>Select Where you want to Withdraw :</label>
<hr>
                                               <select class="ng-untouched ng-pristine ng-valid et-input" style="max-width: 110px;" name="selectedwallet" required="">
                                                                                      
                         <option value="roi">Profit ROI - $<?php echo  number_format($userDetail['current_trading'], 2);  ?></option>
                         <option value="bonus">Referral Bonus - $<?php echo  number_format($userDetail['refbal'], 2);  ?></option>
                          <option value="capital">Capital - $<?php echo  number_format($userDetail['fundfromdeposit'], 2);  ?></option>
                    
                       
                                                                                                 </select>
                                                                                                 <hr>





                                               <!-- <label class="input-group-text" style="margin-bottom: 0rem;">Amount</label> -->
<label>Select Payment Method:</label>
<hr>
                                               <select class="ng-untouched ng-pristine ng-valid et-input" style="max-width: 110px;" name="method" required="">
                                                                                          <option value="BTC">Bitcoin - BTC</option>
                         <option value="BCH">Bitcoin Cash - BCH</option>
                         <option value="ETH">Ethereum - ETH</option>
                          <option value="USDT-TRC20">USDT-TRC20 - TRON</option>
                           <option value="USDT-ERC20">USDT-ERC20 </option>
                       
                                                                                                 </select>
                                                                                                 <hr>
                                                                                                 
                        <label>Add Amount (in USD):</label>                                                                          
                                               <input style="height: 50px;" type="number"  min="0" max="" name="amount" step="0.01" class="ng-untouched ng-pristine ng-valid et-input" required="" placeholder="500.00">
                                           </div>

                                         

<div class="input-group mb-3">


<label>Wallet Address:</label>
                                           <input style="height: 50px;" type="text"  class="ng-untouched ng-pristine ng-valid et-input" name="wallet" placeholder="Enter wallet Address" required="">
                                       </div>


<br>


              




                                        <div _ngcontent-ng-c3641117842="" automation-id="credit-card-v2-credit-card-currency-disclaimer" class="et-margin-top-l et-text-align-center">
                                            <p _ngcontent-ng-c3641117842="" class="ets-info cmp-credit-card-disclaimer ng-star-inserted"><span class="et-color-black et-bold-font">Note: </span>Make sure to confirm your withdrawal address.</p><!---->
                                        </div>
              
        


                            <section _ngcontent-ng-c4198248727="" class="action-bar"><!---->
                                <button type="submit" name="withdrawth"  _ngcontent-ng-c4198248727="" automation-id="got-it" class="ets-button-basic ets-button-big ets-button-primary ng-star-inserted"> Withdraw </button><!----></section>

                                
                                </form> </div>
                    </et-withdraw-amount><!----><!----><!----><!----><!----><!----><!----><!----><!----><!----></et-withdraw><!----></et-dialog-container></div>
    </div>
</div>
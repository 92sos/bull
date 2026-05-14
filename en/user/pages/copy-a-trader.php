<?php

$trx=$_GET['trx'];
//$tid=$_GET['tid'];

    $token = '0123456789787833';
    $token = str_shuffle($token);
    $token = substr($token, 0, 1);
?>





     <?php
										$ret=mysqli_query($db,"select * from copy_traders where copy_traders.channel_id='".$_GET['trx']."' ORDER BY id DESC 
										LIMIT 1");
										$num=mysqli_num_rows($ret);
											if($num>0)
											{
										while ($rvw=mysqli_fetch_array($ret)) {

										?>


<div class="cdk-overlay-container" style="margin-top: 50px;">
    <div class="cdk-overlay-backdrop cdk-overlay-dark-backdrop cdk-overlay-backdrop-showing"></div>
    <div class="cdk-global-overlay-wrapper" dir="ltr" style="justify-content: center; align-items: center;">
        <div id="cdk-overlay-1" style="overflow: scroll;" class="cdk-overlay-pane" style="max-width: 100vw; position: static;"><et-dialog-container tabindex="-1" class="dialog-container ng-tns-c1415986070-96 ng-trigger ng-trigger-dialogContainer ng-star-inserted" _nghost-ng-c1415986070="" style="transform: none;"><et-manage-copy-trade _nghost-ng-c2025212484="" class="ng-star-inserted">
                    <div _ngcontent-ng-c2025212484="" automation-id="copy-trade-dlg" class="trad-exe">
                        <div _ngcontent-ng-c2025212484="" class="trad-exe-head">
                            <div _ngcontent-ng-c2025212484="" class="trad-exe-head-buttons pointer et-flex-justify-center et-flex-align-center">
                                
                                
                            </div>
                            <div _ngcontent-ng-c2025212484="" automation-id="copy-trade-head-title" class="trad-exe-head-title"> Copy this Investor </div>
                        </div><!---->
                        <div style="overflow: scroll;"  _ngcontent-ng-c2025212484="" class="ng-star-inserted" style="">
                           <form method="POST" action="">
                            <div _ngcontent-ng-c2025212484="" class="trad-exe-main">
                                <div _ngcontent-ng-c2025212484="" class="trad-exe-wrap">
                                    <div _ngcontent-ng-c2025212484="" class="trad-exe-main-head">
                                        <div _ngcontent-ng-c2025212484="" class="trad-exe-avatar-ph"><img _ngcontent-ng-c2025212484="" alt="" automation-id="copy-trade-avatar" class="trad-exe-avatar" src="./assetsportfolio/<?php echo $rvw['image']; ?>"></div>
                                        <div _ngcontent-ng-c2025212484="" class="trad-exe-main-head-title inline-flex-col"><span _ngcontent-ng-c2025212484="" automation-id="copy-trade-mirror-username" class="copy-trade-mirror-username"> <?php echo $rvw['username']; ?> </span><span _ngcontent-ng-c2025212484="" automation-id="copy-trade-mirror-displayName" class="trad-exe-main-head-title-top ng-star-inserted"> <?php echo $rvw['name']; ?> </span><!----><!----></div>
                                    </div>
                                    <div _ngcontent-ng-c2025212484="" class="trad-exe-main-steppers">
                                        <div _ngcontent-ng-c2025212484="" class="trad-exe-sublabel ng-star-inserted"><span _ngcontent-ng-c2025212484="" automation-id="copy-trade-amount-error-label" class="trad-exe-sublabel-minor trad-exe-error">Deposit $<?php echo  number_format($rvw['min_amount'], 2);  ?> in order to open this copy</span></div><!---->
                                    </div>
                                    <div _ngcontent-ng-c2025212484="" class="trad-exe-box">
                                        <div _ngcontent-ng-c2025212484="" class="trad-exe-box-body"><a _ngcontent-ng-c2025212484="" automation-id="copy-trade-box-title" class="trad-exe-box-body-title">
                                                <div _ngcontent-ng-c2025212484="" class="copy-trade-stoploss-text-and-amount"><span _ngcontent-ng-c2025212484="" automation-id="copy-trade-box-title-text" class="trad-exe-box-body-title-text">Close this investment if <span class="negative">its value drops below</span>:</span><span _ngcontent-ng-c2025212484="" automation-id="manage-copy-trade-sl-amount" class="copy-trade-sl-amount"> $50.00 </span></div><!---->
                                            </a><!----></div>
                                        <div _ngcontent-ng-c2025212484="" class="copy-trade-copy-info ng-star-inserted" style="">
                                            <div _ngcontent-ng-c2025212484="" class="copy-trade-stoploss"><et-stepper-row _ngcontent-ng-c2025212484="" _nghost-ng-c4077469916="">
                                                    <div _ngcontent-ng-c4077469916="" class="stepper-row-stepper-ph">
                                                        <div _ngcontent-ng-c4077469916="" class="stepper-row-sublabel-top"></div>
                                                        <div _ngcontent-ng-c4077469916="" transclude-area="title" class="stepper-row-stepper-label">
                                                            <div _ngcontent-ng-c2025212484="" title="" automation-id="copy-trade-stop-loss-stepper-title"> Amount </div>
                                                        </div><et-plus-minus-input _ngcontent-ng-c2025212484="" center="" automation-id="copy-trade-stop-loss-input" _nghost-ng-c2419305287="">
                                                            <div _ngcontent-ng-c2419305287="" novalidate="" class="stepper">

                                                                
                                                                
                                                                
                                                                
                                                                
                                                                <input _ngcontent-ng-c2419305287="" name="amount_traded" automation-id="plus-minus-input-value" class="stepper-value" min="<?php echo $rvw['min_amount'];  ?>" type="number">
                                                           
                                                           <input name="total_stop_loss" value="5" type="hidden" /> 
                                                           
                                                            <input value="<?php echo $rvw['fees']; ?>" name="feeAmount" type="hidden" /> 
                                                            
                                                            <input value="<?php echo $rvw['name']; ?>" name="Cname" type="hidden" /> 
                                                                
                                                                
                                                            </div>
                                                        </et-plus-minus-input>
                                                        
                                                    </div>
                                                    <div _ngcontent-ng-c2025212484="" bottom="" class="trad-exe-sublabel">
                                                        <div _ngcontent-ng-c2025212484="" class="ng-star-inserted"><span _ngcontent-ng-c2025212484="" automation-id="copy-trade-stop-loss-min-max-label" class="trad-exe-sublabel-minor"> Min </span><span _ngcontent-ng-c2025212484="" automation-id="copy-trade-stop-loss-min-value" class="trad-exe-sublabel-major"> $<?php echo  number_format($rvw['min_amount'], 2);  ?> </span><span _ngcontent-ng-c2025212484="" automation-id="copy-trade-stop-loss-min-max-label" class="trad-exe-sublabel-minor">Max </span><span _ngcontent-ng-c2025212484="" automation-id="copy-trade-stop-loss-max-value" class="trad-exe-sublabel-major"> $1,000,000.00 </span></div><!----><!---->
                                                    </div>
                                                </et-stepper-row></div>
                                        </div>
                                    </div><!----><!---->
                                    <div _ngcontent-ng-c2025212484="" class="ng-star-inserted">
                                        <div _ngcontent-ng-c2025212484="" automation-id="manage-copy-trade-unrealized-copy-disclaimer" class="copy-disclaimer start ng-star-inserted" style="">
                                            <div _ngcontent-ng-c2025212484="" automation-id="copy-trade-disclaimer-as-list" class="copy-disclaimer-list">
                                                <div _ngcontent-ng-c2025212484="" automation-id="copy-trade-disclaimer-as-list-title" class="ets-plain-text ets-semi-bold"> Please Note: </div>
                                                <ul _ngcontent-ng-c2025212484="" automation-id="copy-trade-disclaimer-as-list-ul" class="ets-info">
                                                    <li>This investment will proportionally copy this investor’s portfolio and trades</li>
                                                </ul>
                                            </div>
                                        </div><!---->
                                        <div _ngcontent-ng-c2025212484="" automation-id="manage-copy-trade-unrealized-copy-disclaimer-us" class="copy-disclaimer start ng-star-inserted"><span _ngcontent-ng-c2025212484=""> By investing, you are instructing <?php echo $sitename; ?> to move funds to APEX to facilitate the trading of stocks. You are also instructing <?php echo $sitename; ?> to buy any relevant crypto assets in this investment. </span></div><!---->
                                    </div><!---->
                                </div>
                                <div _ngcontent-ng-c2025212484="" class="trad-exe-button-wrap">
                                    <div _ngcontent-ng-c2025212484="" class="trad-exe-button-ph"><!----><!----><button type="submit" name="subscribe" _ngcontent-ng-c2025212484="" class="trad-exe-button ng-star-inserted"> Invest </button><!----></div>
                                </div>
                                
                                </form>
                            </div>
                        </div><!---->
                    </div>
                </et-manage-copy-trade><!----></et-dialog-container></div>
    </div>
</div>



   <?php } } else{ ?>
										
                <div class="overview__wrap">
                <div class="overview__table">
                    <div class="row" style="margin: 100px auto;">
                      <div class="col-md-12 text-center">
                        <img src="assets/app/empty.svg" style="width: 200px;">
                        <p class="mt-2"> No data to show </p>
                      </div>
                    </div>
                   </div>
              </div>
                          
                              
                
               <?php } ?>    
<et-sign-up-box [ab-tests-results]="$resolve.abTestsResults" class="ng-scope" _nghost-ng-c3358041641="" ng-version="16.2.12">
    <div _ngcontent-ng-c3358041641="" class="sign-up-box-container-inner"><et-sign-up _ngcontent-ng-c3358041641="" _nghost-ng-c2468919482="" class="ng-star-inserted">
            <div _ngcontent-ng-c2468919482="" class="sign-up-container-fluid"><!---->
                <div _ngcontent-ng-c2468919482="" class="sign-up-new-container ng-star-inserted"><!----><!---->
                    <div _ngcontent-ng-c2468919482="" class="sign-up-container">
                        <div _ngcontent-ng-c2468919482="" class="sign-up landing-page">
                            <div _ngcontent-ng-c2468919482="" class="sign-up-container-inner slim-view slim-view-new">
                                <div _ngcontent-ng-c2468919482="" class="sign-up-form-wrapper"><et-sign-up-form _ngcontent-ng-c2468919482="" _nghost-ng-c3373931585="" class="ng-star-inserted">
                                        <div _ngcontent-ng-c3373931585="" id="registrationForm" class="sign-up-form-container height-unset">
                                           
                                           
                                           
                                            <form action="" method="POST" _ngcontent-ng-c3373931585="" novalidate="" autocomplete="off" class="ng-untouched ng-pristine ng-invalid">
                                                
                                                
                                                
                                                
                                                  
		
              
                                                <div _ngcontent-ng-c3373931585=""><!----><!---->
                                                    <div _ngcontent-ng-c3373931585="" class="mobile-logo-container ng-star-inserted"><!---->
                                                        <div _ngcontent-ng-c3373931585="" class="login-form-logo ng-star-inserted"></div><!---->
                                                    </div><!----><!----><!---->
                                                    <div _ngcontent-ng-c3373931585="" class="et-flex-center et-flex-between title-wrapper ng-star-inserted">
                                                        <div _ngcontent-ng-c3373931585="" class="flex-column-center">

                                                        <img src="assets/logo.png" width="90px"><br>
                                                            <div _ngcontent-ng-c3373931585="" class="main-title ng-star-inserted"><!---->
                                                                
                                                                <h1 _ngcontent-ng-c3373931585="" automation-id="sign-up-join-title" class="ets-title-main ng-star-inserted"><span _ngcontent-ng-c3373931585="">Join <?php echo $sitename; ?></span></h1><!----><!---->
                                                            </div><!----><!---->
                                                        </div>
                                                    </div><!----><!----><!----><!---->
                                                    
                                                    
                                                    
                                                    	  <?php if ($msg != '') { ?>
            <div id="login-alert" style="color:red;" class="alert alert-danger col-sm-12"><?php echo $msg; ?></div>                            
          <?php } ?>


             <?php
              $_SESSION['reference'] = $reference;
              echo '<input type="hidden" name="upline" value="' . htmlspecialchars($reference) . '" />';
              ?>
              <?php
              echo '<input type="hidden" name="reference_email" value="' . htmlspecialchars($reference_email) . '" /> <input type="hidden" name="reg_user" value="reg_user" />';
              ?>
              
                                                    
                                                    
                                                    <et-signup-social _ngcontent-ng-c3373931585="" _nghost-ng-c3570336410="" class="ng-star-inserted">
                                                        <div _ngcontent-ng-c3570336410="" class="social-wrapper ng-star-inserted">
                                                            <div _ngcontent-ng-c3570336410="" automation-id="sign-up-button-ph" class="sign-up-social-container margin-top-sso-new-position new-social-container"><button _ngcontent-ng-c3570336410="" type="button" class="sign-up-new-social-button ng-star-inserted">
                                                                    <!-- <div _ngcontent-ng-c3570336410="" automation-id="sign-up-button-google" class="g-container-new">
                                                                        <div class="S9gUrf-YoZ4jf" style="position: relative;">
                                                                            <div></div><iframe src="https://accounts.google.com/gsi/button?tywsFk5Q&amp;hl=en-gb" allow="identity-credentials-get" id="gsi_49265_573625" title="Sign in with Google Button" style="display: block; position: relative; top: 0px; left: 0px; height: 44px; width: 410px; border: 0px; margin: -2px -10px;"></iframe>
                                                                        </div>
                                                                    </div> -->
                                                                </button><!----><!----><!----><!----><!----></div>
                                                        </div>
                                                        <div _ngcontent-ng-c3570336410="" class="social-wrapper-title social-wrapper-title-new ng-star-inserted"><span _ngcontent-ng-c3570336410="">-</span></div><!----><!----><!---->
                                                    </et-signup-social><!----><!---->
                                                    <div _ngcontent-ng-c3373931585="" class="ng-star-inserted">
                                                        <div _ngcontent-ng-c3373931585="" class="input-wrapper ng-star-inserted">
                                                            <div _ngcontent-ng-c3373931585=""><et-sign-up-shared-form-field-email _ngcontent-ng-c3373931585="" _nghost-ng-c3395075797=""><ets-input _ngcontent-ng-c3395075797="" class="rtl-responsive" _nghost-ng-c143139028="">
                                                                        <div _ngcontent-ng-c143139028="" class="ets-input-row-ph ets-input-small">
                                                                            
                                                                            <input _ngcontent-ng-c3395075797="" etinputfield="" type="email" name="email" automation-id="sign-up-email-input" value="" tabindex="3" autocomplete="new-email" class="ng-untouched ng-pristine ng-invalid ets-input-row" placeholder="1" style="padding-inline-end: 12px;"><span _ngcontent-ng-c143139028="" class="ets-line-animation"></span><label _ngcontent-ng-c3395075797="" etslabelinputslot="">Email</label><!----><!----><!----><!----><!---->
                                                                            <div _ngcontent-ng-c143139028="" class="ets-input-icon-wrapper">
                                                                                <div _ngcontent-ng-c3395075797="" etsendinputslot="" class="ets-end-input-slot"></div>
                                                                            </div>
                                                                        </div>
                                                                    </ets-input></et-sign-up-shared-form-field-email></div>
                                                        </div>
                                                    </div>


                                                    <div _ngcontent-ng-c3373931585="" class="input-wrapper ng-star-inserted"><ets-input _ngcontent-ng-c3373931585="" class="rtl-responsive" _nghost-ng-c143139028="">
                                                            <div _ngcontent-ng-c143139028="" class="ets-input-row-ph ets-input-small">
                                                               
                                                               
                                        
                                         <input _ngcontent-ng-c3373931585="" etinputfield="" name="firstname" automation-id="sign-up-user-name-input" tabindex="4" autocomplete="new-username" type="text" class="ng-untouched ng-pristine ng-invalid ets-input-row" placeholder="1">
                                                                <span _ngcontent-ng-c143139028="" class="ets-line-animation"></span><label _ngcontent-ng-c3373931585="" etslabelinputslot="">First Name</label><!----><!----><!----><!----><!---->
                                                                <div _ngcontent-ng-c143139028="" class="ets-input-icon-wrapper"></div>
                                                            </div>
                                                        </ets-input></div>






                                                        <div _ngcontent-ng-c3373931585="" class="input-wrapper ng-star-inserted"><ets-input _ngcontent-ng-c3373931585="" class="rtl-responsive" _nghost-ng-c143139028="">
                                                            <div _ngcontent-ng-c143139028="" class="ets-input-row-ph ets-input-small">
                                                                <input _ngcontent-ng-c3373931585="" etinputfield="" name="lastname" automation-id="sign-up-user-name-input" tabindex="4" autocomplete="new-username" type="text" class="ng-untouched ng-pristine ng-invalid ets-input-row" placeholder="1">
                                                                <span _ngcontent-ng-c143139028="" class="ets-line-animation"></span><label _ngcontent-ng-c3373931585="" etslabelinputslot="">Last Name</label><!----><!----><!----><!----><!---->
                                                                <div _ngcontent-ng-c143139028="" class="ets-input-icon-wrapper"></div>
                                                            </div>
                                                        </ets-input></div>




                                                        <div _ngcontent-ng-c3373931585="" class="input-wrapper ng-star-inserted"><ets-input _ngcontent-ng-c3373931585="" class="rtl-responsive" _nghost-ng-c143139028="">
                                                            <div _ngcontent-ng-c143139028="" class="ets-input-row-ph ets-input-small">
                                                            
                                                            
                                                            
                                        <input _ngcontent-ng-c3373931585="" etinputfield="" formcontrolname="username" name="username" automation-id="sign-up-user-name-input" tabindex="4" autocomplete="new-username" type="text" class="ng-untouched ng-pristine ng-invalid ets-input-row" placeholder="1">
                                                                <span _ngcontent-ng-c143139028="" class="ets-line-animation"></span><label _ngcontent-ng-c3373931585="" etslabelinputslot="">Username</label><!----><!----><!----><!----><!---->
                                                                <div _ngcontent-ng-c143139028="" class="ets-input-icon-wrapper"></div>
                                                            </div>
                                                        </ets-input></div>



                                                        <div _ngcontent-ng-c3373931585="" class="input-wrapper ng-star-inserted"><ets-input _ngcontent-ng-c3373931585="" class="rtl-responsive" _nghost-ng-c143139028="">
                                                            <div _ngcontent-ng-c143139028="" class="ets-input-row-ph ets-input-small">
                                                                
                                                                
                                        <input _ngcontent-ng-c3373931585="" etinputfield="" name="usercountry" automation-id="sign-up-user-name-input" tabindex="4" autocomplete="new-username" type="text" class="ng-untouched ng-pristine ng-invalid ets-input-row" placeholder="1">
                                                                <span _ngcontent-ng-c143139028="" class="ets-line-animation"></span><label _ngcontent-ng-c3373931585="" etslabelinputslot="">Country</label><!----><!----><!----><!----><!---->
                                                                <div _ngcontent-ng-c143139028="" class="ets-input-icon-wrapper"></div>
                                                            </div>
                                                        </ets-input></div>
                                                        
                                                        
                                                        
                                                        
                                                        
                                                        
                                                        
                                                        
                                                            <div _ngcontent-ng-c3373931585="" class="input-wrapper ng-star-inserted"><ets-input _ngcontent-ng-c3373931585="" class="rtl-responsive" _nghost-ng-c143139028="">
                                                            <div _ngcontent-ng-c143139028="" class="ets-input-row-ph ets-input-small">
                                                                
                                                                
                                        <input _ngcontent-ng-c3373931585="" etinputfield="" name="mobile" automation-id="sign-up-user-name-input" tabindex="4" autocomplete="new-username" type="text" class="ng-untouched ng-pristine ng-invalid ets-input-row" placeholder="1">
                                                                <span _ngcontent-ng-c143139028="" class="ets-line-animation"></span><label _ngcontent-ng-c3373931585="" etslabelinputslot="">Phone</label><!----><!----><!----><!----><!---->
                                                                <div _ngcontent-ng-c143139028="" class="ets-input-icon-wrapper"></div>
                                                            </div>
                                                        </ets-input></div>



                                                    <div _ngcontent-ng-c3373931585="" class="input-wrapper ng-star-inserted"><et-sign-up-shared-form-field-password _ngcontent-ng-c3373931585="" _nghost-ng-c1081678687="">
                                                            <div _ngcontent-ng-c1081678687="" etclickoutside="" class="password-wrapper"><ets-input _ngcontent-ng-c1081678687="" class="rtl-responsive" _nghost-ng-c143139028="">
                                                                    <div _ngcontent-ng-c143139028="" class="ets-input-row-ph ets-input-small"><input _ngcontent-ng-c1081678687="" etinputfield="" tabindex="5" automation-id="sign-up-password-input" name="password_1" type="password" autocomplete="new-password" class="ng-untouched ng-pristine ng-invalid ets-input-row" placeholder="1"><span _ngcontent-ng-c143139028="" class="ets-line-animation"></span><label _ngcontent-ng-c1081678687="" etslabelinputslot="">Password</label><!----><!----><!----><!---->
                                                                        <div _ngcontent-ng-c143139028="" class="ets-input-icon-wrapper"></div>
                                                                    </div>
                                                                </ets-input><!----><!----></div>
                                                        </et-sign-up-shared-form-field-password></div>
                                                        
                                                        
                                                        
                                                        
                                                        
                                                        
                                                        
                                                        
                                                        <div _ngcontent-ng-c3373931585="" class="input-wrapper ng-star-inserted"><et-sign-up-shared-form-field-password _ngcontent-ng-c3373931585="" _nghost-ng-c1081678687="">
                                                            <div _ngcontent-ng-c1081678687="" etclickoutside="" class="password-wrapper"><ets-input _ngcontent-ng-c1081678687="" class="rtl-responsive" _nghost-ng-c143139028="">
                                                                    <div _ngcontent-ng-c143139028="" class="ets-input-row-ph ets-input-small"><input _ngcontent-ng-c1081678687="" etinputfield="" tabindex="5" automation-id="sign-up-password-input" name="password_2" type="password" autocomplete="new-password" class="ng-untouched ng-pristine ng-invalid ets-input-row" placeholder="1"><span _ngcontent-ng-c143139028="" class="ets-line-animation"></span><label _ngcontent-ng-c1081678687="" etslabelinputslot="">Confirm Password</label><!----><!----><!----><!---->
                                                                        <div _ngcontent-ng-c143139028="" class="ets-input-icon-wrapper"></div>
                                                                    </div>
                                                                </ets-input><!----><!----></div>
                                                        </et-sign-up-shared-form-field-password></div><!---->




                                                    <div _ngcontent-ng-c3373931585="" class="ng-star-inserted">
                                                        <div _ngcontent-ng-c3373931585="" class="checkbox-container"><et-sign-up-shared-form-field-terms _ngcontent-ng-c3373931585="" _nghost-ng-c375457651="" class="ng-star-inserted"><ets-checkbox _ngcontent-ng-c375457651="" automation-id="sign-up-checkbox-terms" class="rtl-responsive ets-control-host ng-untouched ng-pristine ng-invalid" role="checkbox" aria-checked="false" aria-disabled="false"><label class="ets-checkbox-wrapper ets-checkbox-label">
                                                                        <div class="ets-checkbox"></div>
                                                                        <div class="ets-checkbox-label ets-info">
                                                                           
                                                                           
                                                                           <input class="ets-checkbox-animation ets-icon-check" value="1" checked type="hidden" required><span> By Proceeding, you agreed to accept the rule and Regulation of <?php echo $sitename; ?> USA LLC (crypto trading) and <?php echo $sitename; ?> USA Securities Inc. (stock, ETF, and options trading). Customer Agreement for residents of Hawaii, Nevada, New York, Puerto Rico and US Virgin Islands.</span>
                                                                        </div>
                                                                    </label></ets-checkbox><ets-checkbox _ngcontent-ng-c375457651="" automation-id="sign-up-checkbox-policies" class="rtl-responsive ets-control-host ng-untouched ng-pristine ng-invalid" role="checkbox" aria-checked="false" aria-disabled="false"><label class="ets-checkbox-wrapper ets-checkbox-label">
                                                                        <div class="ets-checkbox"></div>
                                                                        <div class="ets-checkbox-label ets-info">
                                                                       
                                                                       
                                                                       
                                                                        <input class="ets-checkbox-animation ets-icon-check" value="2" checked type="hidden" required><span>And also acknowledge that my information will be used in accordance with the terms and condition. </span>
                                                                        </div>
                                                                    </label></ets-checkbox>
                                                                    
                                                      <hr>               
                                                                    
                                                                    
                                                                    
                                                                    </et-sign-up-shared-form-field-terms>
                                                            <div _ngcontent-ng-c3373931585="" automation-id="sign-up-error" class="input-error terms-error error ng-star-inserted"><et-sign-up-shared-form-errors-terms _ngcontent-ng-c3373931585="" _nghost-ng-c731984643=""><!----></et-sign-up-shared-form-errors-terms><et-sign-up-shared-form-errors-server _ngcontent-ng-c3373931585="" class="server-error" _nghost-ng-c2705343211=""><!----></et-sign-up-shared-form-errors-server><!----></div><!----><!----><!---->
                                                        </div><!---->
                                                        
                                                       
                                                        
                                                        <div _ngcontent-ng-c3373931585="" automation-id="sign-up-desk-marketing-consent" class="marketing-consent mobile-on ets-secondary-info ng-star-inserted"> By creating an account, you will receive marketing emails. You may unsubscribe at any time. </div><!---->
                                                        <div _ngcontent-ng-c3373931585="" automation-id="sign-up-risk-disclaimer" class="sign-up-disclaimer risk-disclaimer mobile-on ets-secondary-info ng-star-inserted">All trading involves risk. Only risk capital you're prepared to lose.</div><!---->
                                                        
                                                        
                                                        
                                                        <button name="reg_userx" _ngcontent-ng-c3373931585="" type="submit" automation-id="sign-up-button-submit" class="ets-button-basic ets-button-big ets-button-primary"> Create Account <!----><!----></button>
                                                        <div _ngcontent-ng-c3373931585="" class="et-margin-bottom-l">
                                                            <div _ngcontent-ng-c3373931585="" class="ets-info"><!----></div>
                                                            <div _ngcontent-ng-c3373931585="" class="bottom-disclaimer mobile-on">
                                                                <div _ngcontent-ng-c3373931585="" automation-id="sign-up-desk-risk-disclaimer" class="ets-secondary-info ets-plain-text mobile-off center-text"><span _ngcontent-ng-c3373931585="" class="ng-star-inserted">All trading involves risk. Only risk capital you're prepared to lose.</span><!----><!----><!----></div>
                                                            </div>
                                                        </div>
                                                    </div><!----><!----><!---->
                                                </div><a href="login" _ngcontent-ng-c3373931585="" automation-id="sign-up-login" class="ets-info ets-plain-text login-link ng-star-inserted">Have an account? <span _ngcontent-ng-c3373931585="" class="ets-info ets-semi-bold link">Sign in</span></a><!----><!---->
                                                <div _ngcontent-ng-c3373931585="" class="bottom-disclaimer-desktop ng-star-inserted">
                                                    <div _ngcontent-ng-c3373931585="" automation-id="sign-up-desk-risk-disclaimer" class="ets-secondary-info ets-plain-text mobile-off center-text"><span _ngcontent-ng-c3373931585="" class="ng-star-inserted">All trading involves risk. Only risk capital you're prepared to lose.</span><!----><!----><!----></div>
                                                </div><!---->
                                            </form>
                                        </div><!---->
                                    </et-sign-up-form><!----><!----><!---->
                                    <div _ngcontent-ng-c2468919482="" class="sign-up-lang-picker-container"><et-sign-up-language _ngcontent-ng-c3358041641="" _nghost-ng-c536417101="">
                                            <div _ngcontent-ng-c3358041641="" class="lang-picker-bottom"><et-language-picker _ngcontent-ng-c3358041641="" automation-id-prefix="'signup-dialog'" class="mobile-signup-lang-picker" _nghost-ng-c1762111982=""><!----><a _ngcontent-ng-c1762111982="" class="language-picker-container et-flex-align-center ng-star-inserted" automation-id="general-language-picker-btn-title">
                                                        <div _ngcontent-ng-c1762111982="" class="et-flex-align-center"><span _ngcontent-ng-c1762111982="" class="en-gb et-flag" automation-id="general-language-picker-btn-title-flag"></span><span _ngcontent-ng-c1762111982="" class="language-name" automation-id="general-language-picker-btn-title-text">English</span></div><i _ngcontent-ng-c1762111982="" class="icon-arrow-right"></i>
                                                    </a><!----></et-language-picker></div>
                                        </et-sign-up-language></div>
                                </div>
                            </div>
                        </div>
                    </div><!----><!---->
                </div><!---->
            </div>
        </et-sign-up><!----><!----><!----></div>
</et-sign-up-box>
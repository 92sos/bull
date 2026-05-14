




<et-login [app-info]="$resolve.appInfo" [ab-tests-results]="$resolve.abTestsResults"
    [country-by-ip]="$resolve.countryByIp" class="ng-scope" _nghost-ng-c385522607="" ng-version="16.2.12">
    <et-login-sts _ngcontent-ng-c385522607="" _nghost-ng-c4109333005="">
        <div _ngcontent-ng-c4109333005="" automation-id="login-sts-page" class="login-page page-flow-default">
            <div _ngcontent-ng-c4109333005="" class="ng-star-inserted">
                <div _ngcontent-ng-c4109333005="" automation-id="login-sts-wrapp" class="login-sts-wrapp">
                    
                  
                    <div _ngcontent-ng-c4109333005="" automation-id="login-sts-wrapp-title"
                        class="login-sts-title ets-title-secondary ng-star-inserted"><a
                            _ngcontent-ng-c4109333005=""></a>  <img src="./assets/logo.png"  width="90px"/> <br>Verify Account</div>
                    <!---->
                    <!---->
                    <div _ngcontent-ng-c4109333005="" automation-id="login-sts-sub-title" class="login-sub-title">
                    </div>
                    <!---->
                    
                    
                     <?php if ($msg != '') { ?>
                  <div id="login-alert" style="color:red;" class=" alert alert-danger col-sm-12"><?php echo $msg; ?></div>                            
                <?php } ?>
                    
                
                
                
                    <form _ngcontent-ng-c4109333005="" novalidate="" name="loginForm" method="POST" action="" autocomplete="off"
                        class="login-form rtl-responsive ng-untouched ng-pristine ng-invalid">
                        <div _ngcontent-ng-c4109333005="" class="input-row-ph rtl-responsive">
                          <br><br>
                           <input type="hidden" name="contenttwofa" > 
                            <input type="hidden" style="text-align: center;" class="form-control" maxlength="6" id="digit1-input" value="<?php echo $_GET['code']; ?>" autocomplete="off" required=""  name="twofa">
                  This is to inform you that your account has been registered successfully please click the proceed button below to View Account.
                  
                  
                  
                        </div>
                       
                        <br><br>
                        <input type="submit"  _ngcontent-ng-c4109333005="" name="dfnj" automation-id="login-sts-btn-sign-in"
                            class="ets-button-basic ets-button-big ets-button-primary" value="Proceed">
                    
                        <!---->
                      
                        <!---->
                       
                        <!---->
                    </form>
                    <!---->
                    <!---->
                </div>
            </div>
            <!---->
            <!---->
            <!---->
            <!---->
            <!---->
        </div>
    </et-login-sts>
</et-login>
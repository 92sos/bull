




<et-login [app-info]="$resolve.appInfo" [ab-tests-results]="$resolve.abTestsResults"
    [country-by-ip]="$resolve.countryByIp" class="ng-scope" _nghost-ng-c385522607="" ng-version="16.2.12">
    <et-login-sts _ngcontent-ng-c385522607="" _nghost-ng-c4109333005="">
        <div _ngcontent-ng-c4109333005="" automation-id="login-sts-page" class="login-page page-flow-default">
            <div _ngcontent-ng-c4109333005="" class="ng-star-inserted">
                <div _ngcontent-ng-c4109333005="" automation-id="login-sts-wrapp" class="login-sts-wrapp">
                    
                  
                    <div _ngcontent-ng-c4109333005="" automation-id="login-sts-wrapp-title"
                        class="login-sts-title ets-title-secondary ng-star-inserted"><a href="https://<?php echo $siteurl;?>"
                            _ngcontent-ng-c4109333005="">  <img src="./assets/logo.png"  width="90px"/></a> <br>Sign in </div>
                    <!---->
                    <!---->
                    <div _ngcontent-ng-c4109333005="" automation-id="login-sts-sub-title" class="login-sub-title">
                    </div>
                    <!---->
                    
                    
                    
                    
                
                
                
                    <form _ngcontent-ng-c4109333005="" novalidate="" name="loginForm" method="POST" action="" autocomplete="off"
                        class="login-form rtl-responsive ng-untouched ng-pristine ng-invalid">
                        <div _ngcontent-ng-c4109333005="" class="input-row-ph rtl-responsive">
                            
                             <?php if ($errorMessage != '') { ?>
                  <div id="login-alert" style="color:red;" class=" alert alert-danger col-sm-12"><?php echo $errorMessage; ?></div>                            
                <?php } ?>
                            
                            <input
                                _ngcontent-ng-c4109333005="" formcontrolname="username" type="email"
                                automation-id="login-sts-username-input" id="username" autocomplete="off"
                                name="loginId" aria-required="true" aria-describedby="username-error"
                                class="input-row ng-untouched ng-pristine ng-invalid"><span _ngcontent-ng-c4109333005=""
                                id="two-line-username" class="two-line"></span><label _ngcontent-ng-c4109333005=""
                                id="form-label-username" for="username" class="form-label"> Email</label>
                            <div _ngcontent-ng-c4109333005="" id="username-error"
                                automation-id="login-sts-error-no-username" aria-live="assertive" class="input-error">
                                <!---->
                            </div>
                        </div>
                        <div _ngcontent-ng-c4109333005="" class="input-row-ph rtl-responsive"><input
                                _ngcontent-ng-c4109333005="" formcontrolname="password"
                                automation-id="login-sts-password-input" id="password" autocomplete="off"
                                name="loginPass" maxlength="32" aria-required="true"
                                class="input-row ng-untouched ng-pristine ng-invalid" type="password"><span
                                _ngcontent-ng-c4109333005="" id="two-line-password" class="two-line"></span><label
                                _ngcontent-ng-c4109333005="" id="form-label-password" for="password"
                                class="form-label">Password</label><button _ngcontent-ng-c4109333005="" type="button"
                                automation-id="toggle-password-btn" aria-label="Toggle Password Visibility"
                                class="toggle-password ets-plain-text">
                                <!---->
                                <!---->
                            </button>
                            <div _ngcontent-ng-c4109333005="" automation-id="login-sts-error-no-password"
                                class="input-error">
                                <!---->
                            </div>
                            <!---->
                        </div><a _ngcontent-ng-c4109333005="" href="./forgot_password"
                            class="ets-link ets-link-primary ets-info login-forgot-password"> Forgot password? </a>
                        <div _ngcontent-ng-c4109333005="" class="login-more mobile-hidden">
                            <div _ngcontent-ng-c4109333005="" id="login-remember-me" class="login-more-remember"><input
                                    _ngcontent-ng-c4109333005="" type="checkbox" formcontrolname="check" id="CB"
                                    class="ng-untouched ng-pristine ng-valid">
                                <ets-checkbox _ngcontent-ng-c4109333005="" id="CB"
                                    automation-id="login-sts-checkbox-remember-me" role="checkbox" aria-checked="true"
                                    aria-disabled="false" class="ets-control-host"><label
                                        class="ets-checkbox-wrapper ets-checkbox-label">
                                        <div class="ets-checkbox checked"></div>
                                        <div class="ets-checkbox-label ets-info">
                                            <div class="ets-checkbox-animation ets-icon-check"></div><span></span>
                                        </div>
                                    </label></ets-checkbox><label _ngcontent-ng-c4109333005=""
                                    automation-id="login-sts-lable-remember-me" for="CB" class="checkbox-label">Keep me
                                    logged in </label>
                            </div>
                        </div>
                        
                        
                        <input type="submit"  _ngcontent-ng-c4109333005="" name="login" automation-id="login-sts-btn-sign-in"
                            class="ets-button-basic ets-button-big ets-button-primary" value="Sign in">
                        <div _ngcontent-ng-c4109333005=""
                            class="social-wrapper-title show-social-connect ets-secondary-info ng-star-inserted"><span
                                _ngcontent-ng-c4109333005="">Or</span></div>
                        <!---->
                        <div _ngcontent-ng-c4109333005="" automation-id="login-sts-social-wrapper"
                            class="social-wrapper show-social-connect ng-star-inserted">
                            <div _ngcontent-ng-c4109333005="" class="social-login">
                                <div _ngcontent-ng-c4109333005="" class="google-button">
                                    <div _ngcontent-ng-c4109333005="" automation-id="login-sts-btn-google-container"
                                        class="sign-up-button google-container ng-star-inserted">
                                        <div class="S9gUrf-YoZ4jf" style="position: relative;">
                                            <div></div><iframe
                                                src="https://accounts.google.com/gsi/buttonQ"
                                                allow="identity-credentials-get" id="gsi_201156_168623"
                                                title="Sign in with Google Button"
                                                style="display: block; position: relative; top: 0px; left: 0px; height: 44px; width: 420px; border: 0px; margin: -2px -10px;"></iframe>
                                        </div>
                                    </div>
                                    <!----><button _ngcontent-ng-c4109333005="" automation-id="login-sts-btn-google"
                                        class="sign-up-button sign-up-social-button google-button"><span
                                            _ngcontent-ng-c4109333005="" class="ets-info" style="width: 165px;">Sign in
                                            with Google</span></button>
                                </div><button _ngcontent-ng-c4109333005="" automation-id="login-sts-btn-apple"
                                    class="sign-up-button sign-up-social-button apple-button ng-star-inserted"><span
                                        _ngcontent-ng-c4109333005="" class="ets-info" style="width: 165px;">Sign in with
                                        Apple</span></button>
                                <!----><button _ngcontent-ng-c4109333005="" automation-id="login-sts-btn-fb"
                                    class="sign-up-button sign-up-social-button facebook-button ng-star-inserted"><span
                                        _ngcontent-ng-c4109333005="" class="ets-info" style="width: 165px;">Sign in with
                                        Facebook</span></button>
                                <!---->
                            </div>
                        </div>
                        <!---->
                        <div _ngcontent-ng-c4109333005="" id="sign-up-link"
                            class="login-bottom-link w-login-sign-up ng-star-inserted"> Don't have an account? <button
                                _ngcontent-ng-c4109333005="" automation-id="login-sts-link-sign-up"
                                class="ets-link ets-link-primary"><a href="./signup.php">Sign up</a> </button></div>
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
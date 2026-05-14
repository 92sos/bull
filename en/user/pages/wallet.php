<et-wallet-db _nghost-ng-c294345265="" class="ng-star-inserted">
    <main _ngcontent-ng-c294345265="" class="ng-star-inserted">

        <!-- BALANCE SECTION -->
        <et-wallet-db-balance _ngcontent-ng-c294345265="" _nghost-ng-c2236450077="" automation-id="automation-et-wallet-db-balance" class="ng-star-inserted">
            <section _ngcontent-ng-c2236450077="" class="ng-star-inserted">
                <div _ngcontent-ng-c2236450077="" class="ets-plain-text">Your Available Balance</div>

                <et-stateful-select _ngcontent-ng-c2236450077="" _nghost-ng-c2249161395="" automation-id="automation-et-wallet-db-select-currency" class="ets-control-host ng-pristine ng-valid ng-touched">
                    <et-select _ngcontent-ng-c2249161395="" _nghost-ng-c3799892002="" class="ng-tns-c3799892002-496 ets-chip ets-select ng-star-inserted">
                        <div _ngcontent-ng-c3799892002="" class="ng-tns-c3799892002-496">
                            <div _ngcontent-ng-c2249161395="" class="ng-star-inserted">
                                USD
                            </div>
                        </div>
                    </et-select>
                </et-stateful-select>
            </section>

            <et-wallet-db-balance-footer _ngcontent-ng-c2236450077="" _nghost-ng-c405222168="" class="ng-star-inserted">
                <main _ngcontent-ng-c405222168="">
                    <div _ngcontent-ng-c405222168="">
                        <span _ngcontent-ng-c405222168="" class="ets-currency-font ets-num-xl ets-semi-bold ng-star-inserted">$</span>
                        <span _ngcontent-ng-c405222168="" class="ets-num-xxl ets-semi-bold ng-star-inserted">
                            <?php echo number_format($userDetail['current_trading'] + $userDetail['fundfromdeposit'] + $userDetail['refbal'], 2); ?>
                        </span>
                    </div>

                    <aside _ngcontent-ng-c405222168="" class="ets-secondary-info">
                        <span _ngcontent-ng-c405222168="" class="ng-star-inserted">
                            Account created on <?php echo date("F j, Y ", strtotime($userDetail['created_at'])); ?>
                        </span>
                    </aside>
                </main>
            </et-wallet-db-balance-footer>
        </et-wallet-db-balance>

        <!-- PROGRESS BAR -->
        <et-wallet-db-progress _ngcontent-ng-c294345265="" _nghost-ng-c1643865134="" automation-id="automation-et-wallet-db-progress" class="ng-star-inserted">
            <div _ngcontent-ng-c1643865134="" class="ng-star-inserted">
                <span _ngcontent-ng-c1643865134="" class="et-wallet-gradient-default-type ng-star-inserted" style="width: 100%;"></span>
            </div>
            <main _ngcontent-ng-c1643865134="" class="ng-star-inserted"></main>
        </et-wallet-db-progress>

        <!-- ACTION BUTTONS -->
        <et-wallet-db-actions _ngcontent-ng-c294345265="" _nghost-ng-c2885036237="" class="ets-main-bg ng-star-inserted">
            <a href="./deposit.php"
               _ngcontent-ng-c2885036237=""
               type="button"
               class="ets-button-basic ets-button-basic-outline ets-button-primary ets-button-small ets-start-icon ng-star-inserted"
               automation-id="automation-et-wallet-db-action-deposit-trading">
                <span _ngcontent-ng-c2885036237="" class="ets-icon ets-icon-wallet-add-funds"></span>
                <span _ngcontent-ng-c2885036237="">Add Funds to USD</span>
            </a>
        </et-wallet-db-actions>

        <!-- MAIN WALLET GROUP -->
        <section _ngcontent-ng-c294345265="" class="ng-star-inserted">
            <div _ngcontent-ng-c294345265="">

                <et-wallet-group _ngcontent-ng-c294345265="" _nghost-ng-c2649058956=""
                                 data-component-id="trading" data-status="active"
                                 automation-id="automation-et-wallet-db-group-trading" class="ng-star-inserted">

                    <et-wallet-group-header _ngcontent-ng-c2649058956="" _nghost-ng-c1731118435="" class="ng-star-inserted"></et-wallet-group-header>

                    <et-wallet-db-section _ngcontent-ng-c294345265="" _nghost-ng-c1632481693="" class="ng-star-inserted">

                        <!-- TOTAL ROI -->
                        <et-wallet-db-section-content _ngcontent-ng-c1632481693="" _nghost-ng-c677272672=""
                                                      automation-id="automation-et-wallet-db-section-asset-portfolio"
                                                      data-actionable="" class="ng-star-inserted">

                            <img _ngcontent-ng-c677272672="" loading="lazy"
                                 src="https://etoro-cdn.etorostatic.com/web-client/wallet-tab/assets2/portfolio.svg"
                                 class="ng-star-inserted">

                            <div _ngcontent-ng-c677272672="" class="ets-bold ets-plain-text">Total ROI from Copy Trading</div>

                            <section _ngcontent-ng-c677272672="">
                                <div _ngcontent-ng-c677272672="" class="ng-star-inserted">
                                    <span class="ets-plain-text ets-semi-bold ets-currency-font">$</span>
                                    <span class="ets-num-m">
                                        <?php echo number_format($userDetail['current_trading'], 2); ?>
                                    </span>
                                </div>
                            </section>
                        </et-wallet-db-section-content>

                        <!-- AVAILABLE USD -->
                       

                            <et-wallet-db-section-content _ngcontent-ng-c1632481693="" _nghost-ng-c677272672=""
                                                          automation-id="automation-et-wallet-db-section-asset-portfolio"
                                                          data-actionable="" class="ng-star-inserted">
                                <img _ngcontent-ng-c677272672="" loading="lazy"
                                     src="https://etoro-cdn.etorostatic.com/web-client/wallet-tab/assets2/portfolio.svg"
                                     class="ng-star-inserted">

                                <div _ngcontent-ng-c677272672="" class="ets-info ets-neutral-90">Available USD to Copy Trade</div>

                                 <section _ngcontent-ng-c677272672="">
                                <span _ngcontent-ng-c677272672="" class="ng-star-inserted">
                                    <span class="ets-info ets-neutral-90 ets-thin ets-currency-font">$</span>
                                    <span class="ets-num-xs ets-neutral-90 ets-thin">
                                            <?php echo number_format($userDetail['fundfromdeposit'], 2); ?>
                                        </span>
                                    </span>
                                </section>
                            </et-wallet-db-section-content>
                       

                        <!-- TOTAL DEPOSIT -->
                        <et-wallet-db-section-content _ngcontent-ng-c1632481693="" _nghost-ng-c677272672=""
                                                      automation-id="automation-et-wallet-db-section-asset-portfolio"
                                                      data-actionable="" class="ng-star-inserted">

                            <img _ngcontent-ng-c677272672="" loading="lazy"
                                 src="https://etoro-cdn.etorostatic.com/web-client/wallet-tab/assets2/portfolio.svg"
                                 class="ng-star-inserted">

                            <div _ngcontent-ng-c677272672="" class="ets-info ets-neutral-90">Total Deposit</div>

                            <section _ngcontent-ng-c677272672="">
                                <span _ngcontent-ng-c677272672="" class="ng-star-inserted">
                                    <span class="ets-info ets-neutral-90 ets-thin ets-currency-font">$</span>
                                    <span class="ets-num-xs ets-neutral-90 ets-thin">
                                        <?php echo number_format($userDetail['deposit_wallet'], 2); ?>
                                    </span>
                                </span>
                            </section>
                        </et-wallet-db-section-content>

                        <!-- REFERRAL BONUS -->
                        <et-wallet-db-section-content _ngcontent-ng-c1632481693="" _nghost-ng-c677272672=""
                                                      automation-id="automation-et-wallet-db-section-asset-portfolio"
                                                      data-actionable="" class="ng-star-inserted">

                            <img _ngcontent-ng-c677272672="" loading="lazy"
                                 src="https://etoro-cdn.etorostatic.com/web-client/wallet-tab/assets2/portfolio.svg"
                                 class="ng-star-inserted">

                            <div _ngcontent-ng-c677272672="" class="ets-info ets-neutral-90">Referral Bonus</div>

                            <section _ngcontent-ng-c677272672="">
                                <span _ngcontent-ng-c677272672="" class="ng-star-inserted">
                                    <span class="ets-info ets-neutral-90 ets-thin ets-currency-font">$</span>
                                    <span class="ets-num-xs ets-neutral-90 ets-thin">
                                        <?php echo number_format($userDetail['refbal'], 2); ?>
                                    </span>
                                </span>
                            </section>
                        </et-wallet-db-section-content>






                          <!-- Withdrawal History  -->
                        <et-wallet-db-section-content _ngcontent-ng-c1632481693="" _nghost-ng-c677272672=""
                                                      automation-id="automation-et-wallet-db-section-asset-portfolio"
                                                      data-actionable="" class="ng-star-inserted">

                            <img _ngcontent-ng-c677272672="" loading="lazy"
                                 src="https://etoro-cdn.etorostatic.com/web-client/wallet-tab/assets2/portfolio.svg"
                                 class="ng-star-inserted">

                            <div _ngcontent-ng-c677272672="" class="ets-info ets-neutral-90">Withdrawal Balance </div>

                            <section _ngcontent-ng-c677272672="">
                                <span _ngcontent-ng-c677272672="" class="ng-star-inserted">
                                    <span class="ets-info ets-neutral-90 ets-thin ets-currency-font">$</span>
                                    <span class="ets-num-xs ets-neutral-90 ets-thin">
                                        <?php echo number_format($userDetail['total_withdrawal'], 2); ?>
                                    </span>
                                </span>
                            </section>
                        </et-wallet-db-section-content>


                    </et-wallet-db-section>
                </et-wallet-group>
            </div>

            <!-- BANNERS AREA -->
            <div _ngcontent-ng-c294345265="" data-stickybanners="" class="ng-star-inserted">

                <!-- REFER A FRIEND -->
                <et-wallet-group _ngcontent-ng-c294345265="" _nghost-ng-c2649058956=""
                                 automation-id="automation-et-wallet-db-group-banners-id-RAF"
                                 class="ng-star-inserted">

                    <et-wallet-group-header _ngcontent-ng-c2649058956="" _nghost-ng-c1731118435="" class="ng-star-inserted"></et-wallet-group-header>

                    <et-wallet-banner _ngcontent-ng-c294345265="" _nghost-ng-c2451090046=""
                                      class="ng-star-inserted"
                                      style="--et-wallet-banner__img-width: 156px;">

                        <img _ngcontent-ng-c2451090046="" class="et-wallet-banner__main_image"
                             src="https://etoro-cdn.etorostatic.com/web-client/wallet-tab/banners/refer-a-friend-2.png"
                             style="bottom: 0%; right: 0px;">

                        <section _ngcontent-ng-c2451090046="">
                            <div _ngcontent-ng-c2451090046="" class="ets-title-main ng-star-inserted" style="min-width: 85%;">
                                Invite friends and trade together
                            </div>

                            <div _ngcontent-ng-c2451090046="" class="et-wallet-banner__section__margin-bottom--big">
                                <span _ngcontent-ng-c2451090046="" class="et-wallet-banner__section__content ets-neutral-90 ets-plain-text">
                                    Refer a friend and share the power of social investing on <?php echo $sitename; ?>.
                                </span>
                            </div>

                            <main _ngcontent-ng-c2451090046="">
                                <a href="invite.php"
                                   _ngcontent-ng-c2451090046=""
                                   class="ets-button-basic ets-button-basic-outline ets-button-primary ets-button-small ng-star-inserted"
                                   automation-id="automation-et-wallet-banner-button-outline"
                                   style="min-width: 140px;">
                                    Invite
                                </a>
                            </main>
                        </section>
                    </et-wallet-banner>
                </et-wallet-group>

                <!-- PORTFOLIO APP BANNER -->
                <et-wallet-group _ngcontent-ng-c294345265="" _nghost-ng-c2649058956=""
                                 automation-id="automation-et-wallet-db-group-banners-id-DL_TRADING_APP"
                                 class="ng-star-inserted">

                    <et-wallet-group-header _ngcontent-ng-c2649058956="" _nghost-ng-c1731118435="" class="ng-star-inserted"></et-wallet-group-header>

                    <et-wallet-banner _ngcontent-ng-c294345265="" _nghost-ng-c2451090046=""
                                      class="ng-star-inserted"
                                      style="--et-wallet-banner__img-width: 160px;">

                        <section _ngcontent-ng-c2451090046="">
                            <div _ngcontent-ng-c2451090046="" class="ets-title-main ng-star-inserted" style="min-width: 60%;">Your portfolio on the go</div>

                            <div _ngcontent-ng-c2451090046="" class="et-wallet-banner__section__margin-bottom--small">
                                <span _ngcontent-ng-c2451090046="" class="et-wallet-banner__section__content ets-neutral-90 ets-plain-text" style="min-width: 60%;">
                                    Manage your investments with ease using the <?php echo $sitename; ?> app.
                                </span>
                            </div>

                            <main _ngcontent-ng-c2451090046=""></main>
                        </section>
                    </et-wallet-banner>
                </et-wallet-group>
            </div>
        </section>

    </main>
</et-wallet-db>

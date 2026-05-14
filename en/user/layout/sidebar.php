<div id="sidebar" _ngcontent-ng-c1272297247=""
    class="side-nav ets-scroll-sidenav ets-hover-scroll ng-tns-c1272297247-0 ng-star-inserted "
    style="<?php echo ($nosidebar ? "display: none;" : ""); ?>">
    <et-layout-sidenav _ngcontent-ng-c1272297247="" _nghost-ng-c532554544=""
        class="ng-tns-c1272297247-0 ng-star-inserted">
        <aside _ngcontent-ng-c532554544="" class="nav-all expanded ng-star-inserted" automation-id="menu-layout">
            <div _ngcontent-ng-c532554544="" class="nav-top" automation-id="menu-layout-head-clone">
                <a _ngcontent-ng-c532554544="" href="#" class="top-logo animation-type-fade"
                    automation-id="sidenav-logo"></a>
                <!-- <a _ngcontent-ng-c532554544=""
                    class="expand-collapse-button collapse"
                    automation-id="sidenav-collapse-expand-button"></a> -->
                <a _ngcontent-ng-c532554544="" class="close-menu font-icon ets-icon-small ets-icon-close"
                    onclick="closeSidebar()" automation-id="menu-layout-toggle-menu"></a>
            </div>
            <!---->
            <!---->
            <div _ngcontent-ng-c532554544="" class="nav-mid">
                <div _ngcontent-ng-c532554544="" class="top-gradient ng-star-inserted" style="opacity: 0"></div>
                <!---->
                <div _ngcontent-ng-c532554544="" class="user-area-box ng-star-inserted">
                    <!---->
                    <div _ngcontent-ng-c532554544="" class="user-box ng-star-inserted" automation-id="sidenav-user-box">
                        <a _ngcontent-ng-c532554544="" href="settings.php"><img _ngcontent-ng-c532554544=""
                                class="avatar" src="./assets/profile.png"
                                automation-id="menu-user-avatar" /></a>
                        <div _ngcontent-ng-c532554544="" class="info animation-type-fade">
                            <a _ngcontent-ng-c532554544="" class="username ng-star-inserted"
                                href="settings.php" automation-id="menu-user-page-link">
                                <?php echo $userDetail['username']; ?></a>
                                
                            <!---->
                            <!---->
                            <!---->
                            <!---->
                            <!---->
                        </div>
                    </div>
                    <!---->
                </div>
                <!---->
                <div _ngcontent-ng-c532554544="" class="kyc-box animation-type-fade ng-star-inserted"
                    automation-id="sidenav-kyc-box">
                    <div _ngcontent-ng-c532554544="" class="kyc-info ng-star-inserted"
                        automation-id="sidenav-kyc-load-volunteer-button">
                        <div _ngcontent-ng-c532554544="" class="kyc-percentage" automation-id="sidenav-kyc-percentage">
                            <span class="number">$ <?php echo  number_format($userDetail['current_trading'] +$userDetail['fundfromdeposit'] + $userDetail['refbal'], 2);  ?>  </span> 
                        </div>
                        <div _ngcontent-ng-c532554544="" class="kyc-progress-box">
                            <div _ngcontent-ng-c532554544="" class="progress-bar"
                                automation-id="sidenav-kyc-progress-bar" style="width: 100%"></div>
                        </div>
                       
                    </div>
                    <!---->
                    <!---->
                    <!---->
                </div>
                <!---->
                <!---->
                <!---->
                <!---->
                <nav _ngcontent-ng-c532554544="" class="menus-all">
                    <ul _ngcontent-ng-c532554544="" class="menu-list list1">
                        <li _ngcontent-ng-c532554544="" class="list-item list1-item home animation-type-move"
                            automation-id="sidenav-home">
                            <a _ngcontent-ng-c532554544=""
                                class="menu-item <?php echo $pageTitle == "Home" ? "active" : "" ?>" href="./index"
                                automation-id="sidenav-menu-home"><span _ngcontent-ng-c532554544=""
                                    class="icon font-icon ets-icon-medium"></span><span _ngcontent-ng-c532554544=""
                                    class="text">Home</span>
                                <et-layout-sidenav-tooltip _ngcontent-ng-c532554544="" _nghost-ng-c3597958804=""><span
                                        _ngcontent-ng-c3597958804="" class="menu-tooltip"></span>
                                    <!---->
                                    <!---->
                                </et-layout-sidenav-tooltip>
                            </a>
                        </li>
                        <li _ngcontent-ng-c532554544="" class="list-item list1-item watchlist animation-type-move"
                            automation-id="sidenav-watchlist">
                            <a _ngcontent-ng-c532554544=""
                                class="menu-item <?php echo $pageTitle == "Watchlist" ? "active" : "" ?>"
                                href="./watchlist.php" automation-id="sidenav-menu-watchlists"><span
                                    _ngcontent-ng-c532554544="" class="icon font-icon ets-icon-medium"
                                    automation-id="menu-layout-watchlist-icon"></span><span _ngcontent-ng-c532554544=""
                                    class="text">Watchlist</span>
                                <et-layout-sidenav-tooltip _ngcontent-ng-c532554544="" _nghost-ng-c3597958804=""><span
                                        _ngcontent-ng-c3597958804="" class="menu-tooltip"></span>
                                    <!---->
                                    <!---->
                                </et-layout-sidenav-tooltip>
                            </a>
                        </li>
                        <li _ngcontent-ng-c532554544="" class="list-item list1-item portfolio animation-type-move"
                            automation-id="sidenav-portfolio">
                            <a _ngcontent-ng-c532554544=""
                                class="menu-item <?php echo $pageTitle == "Portfolio" ? "active" : "" ?>"
                                href="./cashflow.php" automation-id="sidenav-menu-portfolio"><span
                                    _ngcontent-ng-c532554544="" class="icon font-icon ets-icon-medium"
                                    automation-id="menu-layout-portfolio-icon"></span><span _ngcontent-ng-c532554544=""
                                    class="text">Transaction History</span>
                                <et-layout-sidenav-tooltip _ngcontent-ng-c532554544="" _nghost-ng-c3597958804=""><span
                                        _ngcontent-ng-c3597958804="" class="menu-tooltip"></span>
                                    <!---->
                                    <!---->
                                </et-layout-sidenav-tooltip>
                            </a>
                        </li>
                        <li _ngcontent-ng-c532554544=""
                            class="list-item list1-item discovery animation-type-move intercom-discovery-btn"
                            automation-id="sidenav-discovery">
                            <a _ngcontent-ng-c532554544=""
                                class="menu-item <?php echo $pageTitle == "Discover" ? "active" : "" ?>"
                                href="./discover-overview.php" automation-id="sidenav-menu-discovery"><span
                                    _ngcontent-ng-c532554544="" class="icon font-icon ets-icon-medium"></span><span
                                    _ngcontent-ng-c532554544="" class="text">Discover</span>
                                <et-layout-sidenav-tooltip _ngcontent-ng-c532554544="" _nghost-ng-c3597958804=""><span
                                        _ngcontent-ng-c3597958804="" class="menu-tooltip"></span>
                                    <!---->
                                    <!---->
                                </et-layout-sidenav-tooltip>
                            </a>
                        </li>
                        <li _ngcontent-ng-c532554544=""
                            class="list-item list1-item wallet animation-type-move ng-star-inserted"
                            automation-id="sidenav-wallet">
                            <a _ngcontent-ng-c532554544=""
                                class="menu-item <?php echo $pageTitle == "Wallet" ? "active" : "" ?>"
                                href="./wallet.php" automation-id="sidenav-menu-wallet-main"><span
                                    _ngcontent-ng-c532554544="" class="icon font-icon ets-icon-medium"></span><span
                                    _ngcontent-ng-c532554544="" class="text">Wallet</span>
                                <et-layout-sidenav-tooltip _ngcontent-ng-c532554544="" _nghost-ng-c3597958804=""><span
                                        _ngcontent-ng-c3597958804="" class="menu-tooltip"></span>
                                    <!---->
                                    <!---->
                                </et-layout-sidenav-tooltip>
                            </a>
                        </li>
                        <!---->
                        <li _ngcontent-ng-c532554544="" automation-id="menu-sep" class="menu-sep animation-type-fade">
                            More
                        </li>
                        <li _ngcontent-ng-c532554544="" class="list-item list2-item copy-trade animation-type-fade"
                            automation-id="sidenav-copy-trade">
                            <a _ngcontent-ng-c532554544="" href="./discover-copytrader.php"
                                class="menu-item <?php echo $pageTitle == "Copy Trader" ? "active" : "" ?>"
                                automation-id="sidenav-menu-people"><span _ngcontent-ng-c532554544=""
                                    class="icon font-icon animation-type-zoom ets-icon-copy-trader ets-icon-medium"
                                    automation-id="menu-layout-people-icon"></span><span _ngcontent-ng-c532554544=""
                                    class="text">Copy Trader</span>
                                <et-layout-sidenav-tooltip _ngcontent-ng-c532554544="" _nghost-ng-c3597958804=""><span
                                        _ngcontent-ng-c3597958804="" class="menu-tooltip"></span>
                                    <!---->
                                    <!---->
                                </et-layout-sidenav-tooltip>
                            </a>
                        </li>
                       
                        <!---->
                       


                       
                        <!---->
                        <li _ngcontent-ng-c532554544=""
                            class="list-item list2-item invite-friends animation-type-fade ng-star-inserted"
                            automation-id="sidenav-invite-friends">
                            <a href="./invite.php" _ngcontent-ng-c532554544=""
                                class="menu-item <?php echo $pageTitle == "Invite Friends" ? "active" : "" ?>"
                                automation-id="sidenav-menu-invite-friends"><span _ngcontent-ng-c532554544=""
                                    class="icon font-icon animation-type-zoom ets-icon-invite-friends ets-icon-medium"
                                    automation-id="menu-layout-refer-friend-icon"></span><span
                                    _ngcontent-ng-c532554544="" class="text">Invite Friends
                                    <!---->
                                    <!---->
                                </span>
                                <et-layout-sidenav-tooltip _ngcontent-ng-c532554544="" _nghost-ng-c3597958804=""><span
                                        _ngcontent-ng-c3597958804="" class="menu-tooltip"></span>
                                    <!---->
                                    <!---->
                                </et-layout-sidenav-tooltip>
                            </a>
                        </li>
                        <!---->
                        <!---->
                        <li _ngcontent-ng-c532554544=""
                            class="list-item list2-item withdrawal animation-type-fade ng-star-inserted"
                            automation-id="sidenav-withdrawal">
                            <a href="./withdraw.php" _ngcontent-ng-c532554544=""
                                class="menu-item <?php echo $pageTitle == "Withdraw Funds" ? "active" : "" ?>"
                                automation-id="sidenav-menu-withdraw"><span _ngcontent-ng-c532554544=""
                                    class="icon font-icon ets-icon-withdrawal ets-icon-medium"
                                    automation-id="menu-layout-withdrawal-icon"></span><span _ngcontent-ng-c532554544=""
                                    class="text">Withdraw Funds</span>
                                <et-layout-sidenav-tooltip _ngcontent-ng-c532554544="" _nghost-ng-c3597958804=""><span
                                        _ngcontent-ng-c3597958804="" class="menu-tooltip"></span>
                                    <!---->
                                    <!---->
                                </et-layout-sidenav-tooltip>
                            </a>
                        </li>
                        <!---->



                         <!---->
                        <!---->
                         <li _ngcontent-ng-c532554544=""
                            class="list-item list2-item config-buttons animation-type-fade ng-star-inserted"
                            automation-id="sidenav-config-buttons">
                            <a href="./wallet" _ngcontent-ng-c532554544=""
                                class="menu-item <?php echo $pageTitle == "Wallet" ? "active" : "" ?>"
                                automation-id="sidenav-menu-withdraw"><span _ngcontent-ng-c532554544=""
                                    class="icon font-icon ets-icon-wallet ets-icon-medium"
                                    automation-id="menu-layout-wallet-icon"></span><span _ngcontent-ng-c532554544=""
                                    class="text">Wallet </span>
                                <et-layout-sidenav-tooltip _ngcontent-ng-c532554544="" _nghost-ng-c3597958804=""><span
                                        _ngcontent-ng-c3597958804="" class="menu-tooltip"></span>
                                    <!---->
                                    <!---->
                                </et-layout-sidenav-tooltip>
                            </a>
                        </li>
                        <!---->




                        <li _ngcontent-ng-c532554544=""
                            class="list-item list2-item config-buttons animation-type-fade ng-star-inserted"
                            automation-id="sidenav-config-buttons">
                            <a _ngcontent-ng-c532554544="" href="./settings.php" class="menu-item ng-star-inserted"
                                automation-id="sidenav-menu-settings"><span _ngcontent-ng-c532554544=""
                                    class="icon font-icon animation-type-zoom ets-icon-medium ets-icon-settings"
                                    automation-id="menu-layout-settings-icon"></span><span _ngcontent-ng-c532554544=""
                                    class="text">Settings</span>
                                <et-layout-sidenav-tooltip _ngcontent-ng-c532554544="" _nghost-ng-c3597958804=""><span
                                        _ngcontent-ng-c3597958804="" class="menu-tooltip"></span>
                                    <!---->
                                    <!---->
                                </et-layout-sidenav-tooltip>
                                <!---->
                            </a>
                            <!---->
                        </li>
                        <!---->
                        <!---->
                        <li _ngcontent-ng-c532554544="" class="list-item list2-item help animation-type-fade"
                            automation-id="sidenav-learn-more">
                            <a _ngcontent-ng-c532554544="" class="menu-item" href="mailto:<?php echo $email_from; ?>"
                                automation-id="sidenav-menu-help"><span _ngcontent-ng-c532554544=""
                                    class="icon font-icon animation-type-zoom ets-icon-tooltip ets-icon-medium"
                                    automation-id="menu-layout-help-icon"></span><span _ngcontent-ng-c532554544=""
                                    class="text">Help &amp;
                                    Resources</span>
                                <et-layout-sidenav-tooltip _ngcontent-ng-c532554544="" _nghost-ng-c3597958804=""><span
                                        _ngcontent-ng-c3597958804="" class="menu-tooltip"></span>
                                    <!---->
                                    <!---->
                                </et-layout-sidenav-tooltip>
                                <!---->
                            </a>
                        </li>
                       
                        <!---->
                        <!---->










                         <!---->
                        <!---->
                        <li _ngcontent-ng-c532554544="" class="list-item list2-item help animation-type-fade"
                            automation-id="sidenav-learn-more">
                            <a _ngcontent-ng-c532554544="" class="menu-item" href="./livetrading"
                                automation-id="sidenav-menu-help"><span _ngcontent-ng-c532554544=""
                                    class="icon font-icon animation-type-zoom ets-icon-copy-trader ets-icon-medium"
                                    automation-id="menu-layout-help-icon"></span><span _ngcontent-ng-c532554544=""
                                    class="text">Live Trading</span>
                                <et-layout-sidenav-tooltip _ngcontent-ng-c532554544="" _nghost-ng-c3597958804=""><span
                                        _ngcontent-ng-c3597958804="" class="menu-tooltip"></span>
                                    <!---->
                                    <!---->
                                </et-layout-sidenav-tooltip>
                                <!---->
                            </a>
                        </li>
                       
                        <!---->
                        <!---->



                        <!---->
                        <!---->
                        <!---->
                        <!---->
                       
                        <!---->
                        <!---->
                        <!---->
                        <li _ngcontent-ng-c532554544=""
                            class="list-item list2-item logout animation-type-fade ng-star-inserted"
                            automation-id="sidenav-logout">
                            <a _ngcontent-ng-c532554544="" href="logout.php"
                                class="menu-item <?php echo $pageTitle == "Logout" ? "active" : "" ?>"
                                automation-id="sidenav-menu-logout"><span _ngcontent-ng-c532554544=""
                                    class="icon font-icon animation-type-zoom ets-icon-logout ets-icon-medium"
                                    automation-id="menu-layout-logout-icon"></span><span _ngcontent-ng-c532554544=""
                                    class="text">Logout</span>
                                <et-layout-sidenav-tooltip _ngcontent-ng-c532554544="" _nghost-ng-c3597958804=""><span
                                        _ngcontent-ng-c3597958804="" class="menu-tooltip"></span>
                                    <!---->
                                    <!---->
                                </et-layout-sidenav-tooltip>
                            </a>
                        </li>
                        <!---->
                    </ul>
                </nav>
                <div _ngcontent-ng-c532554544="" class="bottom-gradient ng-star-inserted" style="opacity: 1"></div>
                <!---->
            </div>
            <div _ngcontent-ng-c532554544="" class="nav-bottom">
                <div _ngcontent-ng-c532554544="" class="cta-box animation-type-fade">
                    <a href="./deposit.php" _ngcontent-ng-c532554544=""
                        class="big-cta above-the-box deposit-btn ng-star-inserted"
                        automation-id="left-menu-deposit-button">
                        Deposit Funds</a>
                    <!---->
                    <!---->
                </div>
                <div _ngcontent-ng-c532554544="" class="mode-box animation-type-fade ng-star-inserted"
                    automation-id="menu-layout-link-mode">
                    <a href="logout.php" _ngcontent-ng-c532554544="" class="icon-arrow-right to-virtual ng-star-inserted"
                        automation-id="sidenav-switch-to-virtual">Logout</a>
                    <!---->
                    <!---->
                </div>
                <!---->
                <!---->
                <!---->
                <div _ngcontent-ng-c532554544="" class="bottom-menu-items animation-type-zoom">
                    <a _ngcontent-ng-c532554544="" href="./assets/settings/" class="menu-item ng-star-inserted"
                        automation-id="sidenav-menu-settings"><span _ngcontent-ng-c532554544=""
                            class="icon font-icon animation-type-zoom ets-icon-medium ets-icon-settings"
                            automation-id="menu-layout-settings-icon"></span><span _ngcontent-ng-c532554544=""
                            class="text">Settings</span>
                        <et-layout-sidenav-tooltip _ngcontent-ng-c532554544="" _nghost-ng-c3597958804=""><span
                                _ngcontent-ng-c3597958804="" class="menu-tooltip"></span>
                            <!---->
                            <!---->
                        </et-layout-sidenav-tooltip>
                        <!---->
                    </a>
                    <!---->
                </div>
            </div>
        </aside>
        <!---->
        <!---->
        <!---->
    </et-layout-sidenav>
    <!---->
    <!---->
</div>
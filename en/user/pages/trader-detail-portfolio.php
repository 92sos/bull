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

<et-user _nghost-ng-c2221439911="" class="ng-star-inserted"><et-copy-button _ngcontent-ng-c2221439911="" automation-id="fl-copy-button" class="hidden-copy-button ng-star-inserted" _nghost-ng-c4186398575=""><button _ngcontent-ng-c4186398575="" automation-id="copy-button-execution" class="et-copy-button ets-button-basic ets-button-primary ets-button-small"> Copy
        </button></et-copy-button>
    <div _ngcontent-ng-c2221439911="" etuilayoutpagescroll="" class="et-main-user-page-layout-container rtl-responsive overflow-scroll et-layout-scrollable-page ng-star-inserted"><a _ngcontent-ng-c2221439911="" class="user-top-anchor"></a><!----><!---->
        <div _ngcontent-ng-c2221439911="" class="et-user-header-wrapper ng-star-inserted"><et-user-header _ngcontent-ng-c2221439911="" _nghost-ng-c3884472482="" class="ng-tns-c3884472482-403 ng-star-inserted">
                <header _ngcontent-ng-c3884472482="" automation-id="user-head-wrapp" class="user-header-container et-bg-white ng-tns-c3884472482-403">
                    <div _ngcontent-ng-c3884472482="" class="user-header-content-wrapper ng-tns-c3884472482-403"><et-breadcrumbs _ngcontent-ng-c3884472482="" isnewdesign="true" automation-id="user-header-breadcrumbs" _nghost-ng-c4029640666="" class="ng-tns-c3884472482-403 ng-star-inserted">
                            <ul _ngcontent-ng-c4029640666="" itemscope="" itemtype="http://schema.org/BreadcrumbList" automation-id="user-head-breadcrumbs" class="head-breadcrumbs new-design">
                                <li _ngcontent-ng-c4029640666="" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem" class="crumb-item ng-star-inserted"><a _ngcontent-ng-c4029640666="" itemprop="item" class="crumb ng-star-inserted" href="./discover-copytrader.php" automation-id="breadcrumbs-name-people"><span _ngcontent-ng-c4029640666="" itemprop="name">People</span></a><!----><!---->
                                    <meta _ngcontent-ng-c4029640666="" itemprop="position" content="1">
                                </li>
                                <li _ngcontent-ng-c4029640666="" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem" class="crumb-item ng-star-inserted"><a _ngcontent-ng-c4029640666="" itemprop="item" class="crumb ng-star-inserted" href="./discover/people/results?sort=-copiers&amp;country=100" automation-id="breadcrumbs-name-results?sort=-copiers&amp;country=100"><span _ngcontent-ng-c4029640666="" itemprop="name">Ireland</span></a><!----><!---->
                                    <meta _ngcontent-ng-c4029640666="" itemprop="position" content="2">
                                </li>
                                <li _ngcontent-ng-c4029640666="" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem" class="crumb-item ng-star-inserted"><a _ngcontent-ng-c4029640666="" itemprop="item" class="crumb ng-star-inserted" href="./trader-detail-overview.php" automation-id="breadcrumbs-name-<?php echo $rvw['username']; ?>"><span _ngcontent-ng-c4029640666="" itemprop="name"><?php echo $rvw['username']; ?></span></a><!----><!---->
                                    <meta _ngcontent-ng-c4029640666="" itemprop="position" content="3">
                                </li><!---->
                            </ul>
                        </et-breadcrumbs><!---->
                        <div _ngcontent-ng-c3884472482="" class="user-header-content et-flex-between ng-tns-c3884472482-403">
                            <div _ngcontent-ng-c3884472482="" class="user-info-container et-flex-between ng-tns-c3884472482-403">
                                <div _ngcontent-ng-c3884472482="" class="user-avatar ng-tns-c3884472482-403"><img _ngcontent-ng-c3884472482="" automation-id="user-head-add-photo-button" class="et-avatar et-avatar-xl ng-tns-c3884472482-403" src="./assetsportfolio/<?php echo $rvw['image']; ?>" alt="<?php echo $rvw['name']; ?>"><!----></div>
                                <div _ngcontent-ng-c3884472482="" class="user-information et-flex-column et-flex-justify-center ng-tns-c3884472482-403">
                                    <div _ngcontent-ng-c3884472482="" class="user-name-container et-flex-align-center et-font-xs ng-tns-c3884472482-403 bigger-name ng-star-inserted"><span _ngcontent-ng-c3884472482="" automation-id="user-header-full-name" class="user-full-name ets-bold ng-tns-c3884472482-403 ets-title-main ng-star-inserted"><?php echo $rvw['name']; ?> </span><!----><!----><!----><!---->
                                        <div _ngcontent-ng-c3884472482="" automation-id="user-header-pi-user-icon-star" class="star-icon-container ng-tns-c3884472482-403 ng-star-inserted"><et-pi-level-star _ngcontent-ng-c3884472482="" class="ng-tns-c3884472482-403" _nghost-ng-c4250290943="">
                                                <div _ngcontent-ng-c4250290943="" class="pi-level-star pi-level-star--5 ng-star-inserted"><svg _ngcontent-ng-c4250290943="" xmlns="http://www.w3.org/2000/svg" width="16" height="15" viewBox="0 0 16 15">
                                                        <path _ngcontent-ng-c4250290943="" fill-rule="evenodd" d="M200 12L195.298 14.472 196.196 9.236 192.392 5.528 197.649 4.764 200 0 202.351 4.764 207.608 5.528 203.804 9.236 204.702 14.472z" transform="translate(-192)"></path>
                                                    </svg></div><!---->
                                            </et-pi-level-star></div><!----><!----><!----><!---->
                                    </div><span _ngcontent-ng-c3884472482="" automation-id="user-header-username" class="user-name ng-tns-c3884472482-403 ets-plain-text ng-star-inserted">@<?php echo $rvw['username']; ?> </span><!----><!----><!----><!---->
                                </div>
                            </div>
                            <div _ngcontent-ng-c3884472482="" class="action-buttons et-flex-center ng-tns-c3884472482-403"><button _ngcontent-ng-c3884472482="" class="et-add-to-watchlist-button-expended et-button-positive-outline ng-tns-c3884472482-403 ng-star-inserted"><et-watchlist-quick-edit _ngcontent-ng-c3884472482="" automation-id="user-header-watchlist-button" class="ng-tns-c3884472482-403" _nghost-ng-c2417841587=""><et-select _ngcontent-ng-c2417841587="" class="no-arrow ng-tns-c206250979-422 ng-star-inserted" _nghost-ng-c206250979="">
                                            <div _ngcontent-ng-c206250979="" class="ng-tns-c206250979-422"><et-select-header _ngcontent-ng-c2417841587="" automation-id="watchlists-quick-edit-btn-add" class="watchlists-edit ng-tns-c206250979-422 following" _nghost-ng-c3317408547="">
                                                    <div _ngcontent-ng-c3317408547="" automation-id="select-header-text" class="header-text"></div><i _ngcontent-ng-c3317408547="" automation-id="select-header-icon-arrow-down" class="icon-arrow-down"></i><i _ngcontent-ng-c3317408547="" class="arrow-down"></i>
                                                </et-select-header><!----></div><!----><!----><!---->
                                        </et-select></et-watchlist-quick-edit><span _ngcontent-ng-c3884472482="" class="watchlist-button-placeholder ng-tns-c3884472482-403"></span></button><et-copy-button _ngcontent-ng-c3884472482="" automation-id="user-page-copy-button-container" btnclass="ets-button-big" _nghost-ng-c4186398575="" class="ng-tns-c3884472482-403 ng-star-inserted"><button _ngcontent-ng-c4186398575="" automation-id="copy-button-execution" class="et-copy-button ets-button-basic ets-button-big ets-button-primary"> Copy
                                    </button></et-copy-button><!----><!----><!----><!----><et-select _ngcontent-ng-c2221439911="" isnewdropdownstyle="true" automation-id="my-user-actions-dropdown" class="no-icon select-header-icon ng-tns-c206250979-423 ng-star-inserted" _nghost-ng-c206250979="">
                                    <div _ngcontent-ng-c206250979="" class="ng-tns-c206250979-423 new-dropdown-style"><et-select-header _ngcontent-ng-c2221439911="" automation-id="user-header-dots-menu-button" class="three-dots-dropdown-header ng-tns-c206250979-423" _nghost-ng-c3317408547="">
                                            <div _ngcontent-ng-c3317408547="" automation-id="select-header-text" class="header-text"><span _ngcontent-ng-c2221439911="" class="ets-icon-three-dots-fill ets-icon-small"></span></div><i _ngcontent-ng-c3317408547="" automation-id="select-header-icon-arrow-down" class="icon-arrow-down"></i><i _ngcontent-ng-c3317408547="" class="arrow-down"></i>
                                        </et-select-header><!----></div><!----><!----><!---->
                                </et-select><!----><!----></div>
                        </div>
                    </div>
                </header><!----><!----><!---->
            </et-user-header></div><!----><!---->
        <div _ngcontent-ng-c2221439911="" class="et-tabs-container"><et-tabs _ngcontent-ng-c2221439911="" _nghost-ng-c183670752="">
                <div _ngcontent-ng-c183670752="" class="tabs-slot-container start-slot ng-star-inserted"><et-tabs-start-slot _ngcontent-ng-c2221439911="" class="tab-slot ng-star-inserted" _nghost-ng-c1322230657="" style="">
                        <div _ngcontent-ng-c2221439911="" class="user-tabs-slot"><et-avatar _ngcontent-ng-c2221439911="" automation-id="user-page-collapsed-avatar" _nghost-ng-c258238721=""><a _ngcontent-ng-c258238721="" class="avatar-ph ng-star-inserted" href="./trader-detail-overview.php"><img _ngcontent-ng-c258238721="" loading="lazy" class="avatar" src="./assetsportfolio/<?php echo $rvw['image']; ?>" alt="<?php echo $rvw['name']; ?>"><span _ngcontent-ng-c258238721="" automation-id="avatar-pi-icon" class="ets-icon-star-fill ets-icon-tiny pi-star-5 ng-star-inserted"></span><!----></a><!----></et-avatar>
                            <div _ngcontent-ng-c2221439911="" class="user-name-container"><span _ngcontent-ng-c2221439911="" class="user-full-name"><?php echo $rvw['name']; ?></span><span _ngcontent-ng-c2221439911="" class="user-name ng-star-inserted">@<?php echo $rvw['username']; ?></span><!----></div>
                        </div>
                    </et-tabs-start-slot><!----></div>
                <nav _ngcontent-ng-c183670752="" class="tabs-container ng-star-inserted">
                    <div _ngcontent-ng-c183670752="" class="edge-start"></div><a _ngcontent-ng-c183670752="" class="et-tab tab-text et-font-xs ng-star-inserted" href="./trader-detail-overview.php" automation-id="et-tab-feed"><span _ngcontent-ng-c183670752="" class="ets-icon-overview-fill ets-icon-small tab-icon ng-star-inserted"></span><!----> Overview <div _ngcontent-ng-c183670752="" class="tab-border"></div></a><a _ngcontent-ng-c183670752="" class="et-tab tab-text et-font-xs ng-star-inserted" href="./trader-detail-stat.php" automation-id="et-tab-stats"><span _ngcontent-ng-c183670752="" class="ets-icon-small ets-icon-stats-fill tab-icon ng-star-inserted"></span><!----> Stats <div _ngcontent-ng-c183670752="" class="tab-border"></div></a><a _ngcontent-ng-c183670752="" class="et-tab tab-text et-font-xs active-tab ng-star-inserted" href="./trader-detail-portfolio.php" automation-id="et-tab-portfolio"><span _ngcontent-ng-c183670752="" class="ets-icon-portfolio-fill ets-icon-small tab-icon ng-star-inserted"></span><!----> Portfolio <div _ngcontent-ng-c183670752="" class="tab-border"></div></a><a _ngcontent-ng-c183670752="" class="et-tab tab-text et-font-xs ng-star-inserted" href="./trader-detail-chart.php" automation-id="et-tab-chart"><span _ngcontent-ng-c183670752="" class="ets-icon-candles-chart-fill ets-icon-small tab-icon ng-star-inserted"></span><!----> Chart <div _ngcontent-ng-c183670752="" class="tab-border"></div></a><!----><!----><!----><!---->
                    <div _ngcontent-ng-c183670752="" class="edge-end"></div>
                </nav><!---->
                <div _ngcontent-ng-c183670752="" class="tabs-slot-container end-slot ng-star-inserted"><et-tabs-end-slot _ngcontent-ng-c2221439911="" class="tab-slot ng-star-inserted" _nghost-ng-c3141274682="" style="">
                        <div _ngcontent-ng-c2221439911="" class="user-tabs-slot">
                            <div _ngcontent-ng-c2221439911="" class="et-flex ng-star-inserted">
                                <div _ngcontent-ng-c2221439911="" class="et-add-to-watchlist-button-collapsed ng-star-inserted"><et-watchlist-quick-edit _ngcontent-ng-c2221439911="" automation-id="user-add-to-watchlist-collapsed-button" _nghost-ng-c2417841587=""><et-select _ngcontent-ng-c2417841587="" class="no-arrow ng-tns-c206250979-407 ng-star-inserted" _nghost-ng-c206250979="">
                                            <div _ngcontent-ng-c206250979="" class="ng-tns-c206250979-407"><et-select-header _ngcontent-ng-c2417841587="" automation-id="watchlists-quick-edit-btn-add" class="watchlists-edit ng-tns-c206250979-407 following" _nghost-ng-c3317408547="">
                                                    <div _ngcontent-ng-c3317408547="" automation-id="select-header-text" class="header-text"></div><i _ngcontent-ng-c3317408547="" automation-id="select-header-icon-arrow-down" class="icon-arrow-down"></i><i _ngcontent-ng-c3317408547="" class="arrow-down"></i>
                                                </et-select-header><!----></div><!----><!----><!---->
                                        </et-select></et-watchlist-quick-edit></div><!----><et-copy-button _ngcontent-ng-c2221439911="" btnclass="ets-button-tiny" automation-id="user-page-copy-button-container" _nghost-ng-c4186398575="" class="ng-star-inserted"><button _ngcontent-ng-c4186398575="" automation-id="copy-button-execution" class="et-copy-button ets-button-basic ets-button-primary ets-button-tiny"> Copy
                                    </button></et-copy-button><!---->
                            </div><!----><et-select _ngcontent-ng-c2221439911="" isnewdropdownstyle="true" automation-id="my-user-actions-dropdown" class="no-icon select-header-icon ng-tns-c206250979-404 ng-star-inserted" _nghost-ng-c206250979="">
                                <div _ngcontent-ng-c206250979="" class="ng-tns-c206250979-404 new-dropdown-style"><et-select-header _ngcontent-ng-c2221439911="" automation-id="user-header-dots-menu-button" class="three-dots-dropdown-header ng-tns-c206250979-404" _nghost-ng-c3317408547="">
                                        <div _ngcontent-ng-c3317408547="" automation-id="select-header-text" class="header-text"><span _ngcontent-ng-c2221439911="" class="ets-icon-three-dots-fill ets-icon-small"></span></div><i _ngcontent-ng-c3317408547="" automation-id="select-header-icon-arrow-down" class="icon-arrow-down"></i><i _ngcontent-ng-c3317408547="" class="arrow-down"></i>
                                    </et-select-header><!----></div><!----><!----><!---->
                            </et-select><!---->
                        </div>
                    </et-tabs-end-slot><!----></div><!----><!---->
            </et-tabs></div><a _ngcontent-ng-c2221439911="" class="user-tabs-swipe-anchor"></a><!----><!----><et-public-portfolio _ngcontent-ng-c2221439911="" _nghost-ng-c2002288156="" class="ng-star-inserted"><!----><!----><!----><!----><et-public-portfolio-overview _ngcontent-ng-c2002288156="" automation-id="cd-public-portfolio-overview" class="public-portfolio-content-wrapper et-flex-column ng-star-inserted" _nghost-ng-c2011755542=""><et-public-portfolio-overview-header _ngcontent-ng-c2011755542="" _nghost-ng-c4194742515="">
                    <div _ngcontent-ng-c4194742515="" class="public-portfolio-header-wrapper et-padding-vertical-s et-bg-white">
                        <div _ngcontent-ng-c4194742515="" class="et-padding-horizontal-m et-flex-align-center et-flex-between"><et-select _ngcontent-ng-c4194742515="" automation-id="cd-public-portfolio-header-dropdown" _nghost-ng-c3799892002="" class="ng-tns-c3799892002-424 ets-select ets-title-main ng-star-inserted">
                                <div _ngcontent-ng-c3799892002="" class="ng-tns-c3799892002-424"><et-select-header _ngcontent-ng-c4194742515="" class="ng-tns-c3799892002-424 ets-icon-chevron-down ets-icon-tiny">Portfolio</et-select-header></div><!----><!---->
                            </et-select>
                            <div _ngcontent-ng-c4194742515="" class="et-flex ng-star-inserted">
                                <div _ngcontent-ng-c4194742515="" automation-id="cd-public-portfolio-header-button-filter" class="ng-star-inserted"><et-select _ngcontent-ng-c4194742515="" _nghost-ng-c3799892002="" class="ng-tns-c3799892002-425 ets-select ng-star-inserted">
                                        <div _ngcontent-ng-c3799892002="" class="ng-tns-c3799892002-425"><et-select-header _ngcontent-ng-c4194742515="" class="ng-tns-c3799892002-425">
                                                <div _ngcontent-ng-c4194742515="" class="ets-icon-filter et-padding-horizontal-s"></div>
                                            </et-select-header></div><!----><!---->
                                    </et-select></div><!----><a _ngcontent-ng-c4194742515="" automation-id="cd-public-portfolio-header-button-chart" class="et-padding-horizontal-s ets-icon-pie" href="./trader-detail-portfolio.php/chart"></a>
                            </div><!---->
                        </div>
                    </div>
                </et-public-portfolio-overview-header><et-public-portfolio-overview-list _ngcontent-ng-c2011755542="" _nghost-ng-c2631752106="" class="ng-star-inserted"><et-table _ngcontent-ng-c2631752106="" _nghost-ng-c1812104698="">
                        <div _ngcontent-ng-c1812104698="" class="et-table-head">
                            <div _ngcontent-ng-c1812104698="" class="et-table-first-cell ng-star-inserted">
                                <div _ngcontent-ng-c2631752106="" automation-id="cd-public-portfolio-table-header-first-cell" class="et-flex-align-center et-bold-font cursor-pointer ng-star-inserted"> Market (24) <!----></div><!---->
                            </div><!---->
                            <div _ngcontent-ng-c1812104698="" class="et-table-head-slot">
                                <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                    <div _ngcontent-ng-c1812104698="" class="et-table-info">
                                        <div _ngcontent-ng-c2631752106="" class="et-flex-align-center cell-margin et-bold-font justify-end ng-star-inserted" automation-id="cd-public-portfolio-table-header-direction"> Direction <!----></div><!---->
                                    </div>
                                </div>
                                <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                    <div _ngcontent-ng-c1812104698="" class="et-table-info">
                                        <div _ngcontent-ng-c2631752106="" class="et-flex-align-center cell-margin et-bold-font et-color-secondary justify-end ng-star-inserted" automation-id="cd-public-portfolio-table-header-invested"> Invested <div _ngcontent-ng-c2631752106="" class="icon-play-arrow desc ng-star-inserted"></div><!----></div><!---->
                                    </div>
                                </div>
                                <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                    <div _ngcontent-ng-c1812104698="" class="et-table-info">
                                        <div _ngcontent-ng-c2631752106="" class="et-flex-align-center cell-margin et-bold-font justify-end ng-star-inserted" automation-id="cd-public-portfolio-table-header-pnl"> P/L(%) <!----></div><!---->
                                    </div>
                                </div>
                                <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                    <div _ngcontent-ng-c1812104698="" class="et-table-info">
                                        <div _ngcontent-ng-c2631752106="" class="et-flex-align-center cell-margin et-bold-font justify-end ng-star-inserted" automation-id="cd-public-portfolio-table-header-value"> Value <!----></div><!---->
                                    </div>
                                </div>
                                <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                    <div _ngcontent-ng-c1812104698="" class="et-table-info">
                                        <div _ngcontent-ng-c2631752106="" class="et-flex-align-center cell-margin et-bold-font et-flex-justify-center ng-star-inserted" automation-id="cd-public-portfolio-table-header-sell"> Sell <!----></div><!---->
                                    </div>
                                </div>
                                <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                    <div _ngcontent-ng-c1812104698="" class="et-table-info">
                                        <div _ngcontent-ng-c2631752106="" class="et-flex-align-center cell-margin et-bold-font et-flex-justify-center ng-star-inserted" automation-id="cd-public-portfolio-table-header-buy"> Buy <!----></div><!---->
                                    </div>
                                </div><!---->
                            </div><!---->
                        </div>
                        <div _ngcontent-ng-c1812104698="" automation-id="table-list" etuilayoutpagescroll="" etuiinfinitescroll="" etuiscrollintop="" class="et-table-body">
                            <div _ngcontent-ng-c2631752106="" sub-head="" automation-id="cd-public-portfolio-table-separator" class="et-padding-horizontal-m">
                                <div _ngcontent-ng-c2631752106="" class="et-padding-vertical-xs et-font-xs et-color-dark-grey"> Last updated on: 07/05/2025 </div>
                            </div>
                            <div _ngcontent-ng-c1812104698="" automation-id="watchlist-grid-instruments-list" class="et-table-row clickable-row ng-star-inserted">
                                <div _ngcontent-ng-c1812104698="" class="et-table-row-main et-flex-align-center ng-star-inserted">
                                    <div _ngcontent-ng-c1812104698="" class="et-table-first-cell ng-star-inserted">
                                        <div _ngcontent-ng-c2631752106="" class="et-flex-align-center ng-star-inserted"><et-portfolio-avatar _ngcontent-ng-c2631752106="" class="et-avatar et-avatar-m et-margin-end-s no-shrink" _nghost-ng-c2113367764="">
                                                <div _ngcontent-ng-c2113367764="" class="portfolio-avatar-wrapper" style="background-color: rgb(247, 247, 247);"><img _ngcontent-ng-c2113367764="" automation-id="trade-item-avatar" class="portfolio-avatar" src="https://etoro-cdn.etorostatic.com/market-avatars/1003/1003_F7F7F7_2C2C2C.svg" alt="META"><!----><!----></div>
                                            </et-portfolio-avatar>
                                            <div _ngcontent-ng-c2631752106="" class="et-flex-column et-flex-justify-center no-min-width">
                                                <div _ngcontent-ng-c2631752106="" automation-id="cd-public-portfolio-table-item-title" class="et-font-xs et-bold-font ellipsis"><!----> META </div><!----><!----><!---->
                                                <div _ngcontent-ng-c2631752106="" class="et-font-xxs et-color-dark-grey ellipsis ng-star-inserted">Meta Platforms Inc</div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                    <div _ngcontent-ng-c1812104698="" class="et-table-body-slot">
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-flex justify-end ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal ng-star-inserted"> Long </div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 7.43% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-positive et-font-s ng-star-inserted"> 138.21% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 17.12% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="">
                                                            <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-sell">
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">S</div>
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 587.16 </div>
                                                            </div><!----><!---->
                                                        </et-buy-sell-button></div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="" class="ng-star-inserted">
                                                        <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-buy">
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">B</div>
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 587.33 </div>
                                                        </div><!----><!---->
                                                    </et-buy-sell-button><!----><!----></div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                </div><!----><!---->
                            </div>
                            <div _ngcontent-ng-c1812104698="" automation-id="watchlist-grid-instruments-list" class="et-table-row clickable-row ng-star-inserted">
                                <div _ngcontent-ng-c1812104698="" class="et-table-row-main et-flex-align-center ng-star-inserted">
                                    <div _ngcontent-ng-c1812104698="" class="et-table-first-cell ng-star-inserted">
                                        <div _ngcontent-ng-c2631752106="" class="et-flex-align-center ng-star-inserted"><et-portfolio-avatar _ngcontent-ng-c2631752106="" class="et-avatar et-avatar-m et-margin-end-s no-shrink" _nghost-ng-c2113367764="">
                                                <div _ngcontent-ng-c2113367764="" class="portfolio-avatar-wrapper" style="background-color: rgb(48, 105, 165);"><img _ngcontent-ng-c2113367764="" automation-id="trade-item-avatar" class="portfolio-avatar" src="https://etoro-cdn.etorostatic.com/market-avatars/4263/4263_3069A5_F7F7F7.svg" alt="WDAY"><!----><!----></div>
                                            </et-portfolio-avatar>
                                            <div _ngcontent-ng-c2631752106="" class="et-flex-column et-flex-justify-center no-min-width">
                                                <div _ngcontent-ng-c2631752106="" automation-id="cd-public-portfolio-table-item-title" class="et-font-xs et-bold-font ellipsis"><!----> WDAY </div><!----><!----><!---->
                                                <div _ngcontent-ng-c2631752106="" class="et-font-xxs et-color-dark-grey ellipsis ng-star-inserted">Workday Inc A</div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                    <div _ngcontent-ng-c1812104698="" class="et-table-body-slot">
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-flex justify-end ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal ng-star-inserted"> Long </div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 6.92% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-positive et-font-s ng-star-inserted"> 13.57% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 7.61% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="">
                                                            <div _ngcontent-ng-c1872382871="" class="prices short-label disabled disabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-sell">
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">S</div>
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 247.77 </div>
                                                            </div><!----><!---->
                                                        </et-buy-sell-button></div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="" class="ng-star-inserted">
                                                        <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-buy">
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">B</div>
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 247.87 </div>
                                                        </div><!----><!---->
                                                    </et-buy-sell-button><!----><!----></div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                </div><!----><!---->
                            </div>
                            <div _ngcontent-ng-c1812104698="" automation-id="watchlist-grid-instruments-list" class="et-table-row clickable-row ng-star-inserted">
                                <div _ngcontent-ng-c1812104698="" class="et-table-row-main et-flex-align-center ng-star-inserted">
                                    <div _ngcontent-ng-c1812104698="" class="et-table-first-cell ng-star-inserted">
                                        <div _ngcontent-ng-c2631752106="" class="et-flex-align-center ng-star-inserted"><et-portfolio-avatar _ngcontent-ng-c2631752106="" class="et-avatar et-avatar-m et-margin-end-s no-shrink" _nghost-ng-c2113367764="">
                                                <div _ngcontent-ng-c2113367764="" class="portfolio-avatar-wrapper" style="background-color: rgb(255, 102, 0);"><img _ngcontent-ng-c2113367764="" automation-id="trade-item-avatar" class="portfolio-avatar" src="https://etoro-cdn.etorostatic.com/market-avatars/1155/1155_FF6600_F7F7F7.svg" alt="BABA"><!----><!----></div>
                                            </et-portfolio-avatar>
                                            <div _ngcontent-ng-c2631752106="" class="et-flex-column et-flex-justify-center no-min-width">
                                                <div _ngcontent-ng-c2631752106="" automation-id="cd-public-portfolio-table-item-title" class="et-font-xs et-bold-font ellipsis"><!----> BABA </div><!----><!----><!---->
                                                <div _ngcontent-ng-c2631752106="" class="et-font-xxs et-color-dark-grey ellipsis ng-star-inserted">Alibaba-ADR</div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                    <div _ngcontent-ng-c1812104698="" class="et-table-body-slot">
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-flex justify-end ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal ng-star-inserted"> Long </div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 6.65% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-positive et-font-s ng-star-inserted"> 0.49% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 6.47% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="">
                                                            <div _ngcontent-ng-c1872382871="" class="prices short-label disabled disabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-sell">
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">S</div>
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 127.67 </div>
                                                            </div><!----><!---->
                                                        </et-buy-sell-button></div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="" class="ng-star-inserted">
                                                        <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-buy">
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">B</div>
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 127.69 </div>
                                                        </div><!----><!---->
                                                    </et-buy-sell-button><!----><!----></div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                </div><!----><!---->
                            </div>
                            <div _ngcontent-ng-c1812104698="" automation-id="watchlist-grid-instruments-list" class="et-table-row clickable-row ng-star-inserted">
                                <div _ngcontent-ng-c1812104698="" class="et-table-row-main et-flex-align-center ng-star-inserted">
                                    <div _ngcontent-ng-c1812104698="" class="et-table-first-cell ng-star-inserted">
                                        <div _ngcontent-ng-c2631752106="" class="et-flex-align-center ng-star-inserted"><et-portfolio-avatar _ngcontent-ng-c2631752106="" class="et-avatar et-avatar-m et-margin-end-s no-shrink" _nghost-ng-c2113367764="">
                                                <div _ngcontent-ng-c2113367764="" class="portfolio-avatar-wrapper" style="background-color: rgb(0, 161, 224);"><img _ngcontent-ng-c2113367764="" automation-id="trade-item-avatar" class="portfolio-avatar" src="https://etoro-cdn.etorostatic.com/market-avatars/1839/1839_00A1E0_F7F7F7.svg" alt="CRM"><!----><!----></div>
                                            </et-portfolio-avatar>
                                            <div _ngcontent-ng-c2631752106="" class="et-flex-column et-flex-justify-center no-min-width">
                                                <div _ngcontent-ng-c2631752106="" automation-id="cd-public-portfolio-table-item-title" class="et-font-xs et-bold-font ellipsis"><!----> CRM </div><!----><!----><!---->
                                                <div _ngcontent-ng-c2631752106="" class="et-font-xxs et-color-dark-grey ellipsis ng-star-inserted">Salesforce Inc</div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                    <div _ngcontent-ng-c1812104698="" class="et-table-body-slot">
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-flex justify-end ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal ng-star-inserted"> Long </div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 6.55% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-positive et-font-s ng-star-inserted"> 25.74% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 7.97% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="">
                                                            <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-sell">
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">S</div>
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 273.27 </div>
                                                            </div><!----><!---->
                                                        </et-buy-sell-button></div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="" class="ng-star-inserted">
                                                        <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-buy">
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">B</div>
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 273.39 </div>
                                                        </div><!----><!---->
                                                    </et-buy-sell-button><!----><!----></div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                </div><!----><!---->
                            </div>
                            <div _ngcontent-ng-c1812104698="" automation-id="watchlist-grid-instruments-list" class="et-table-row clickable-row ng-star-inserted">
                                <div _ngcontent-ng-c1812104698="" class="et-table-row-main et-flex-align-center ng-star-inserted">
                                    <div _ngcontent-ng-c1812104698="" class="et-table-first-cell ng-star-inserted">
                                        <div _ngcontent-ng-c2631752106="" class="et-flex-align-center ng-star-inserted"><et-portfolio-avatar _ngcontent-ng-c2631752106="" class="et-avatar et-avatar-m et-margin-end-s no-shrink" _nghost-ng-c2113367764="">
                                                <div _ngcontent-ng-c2113367764="" class="portfolio-avatar-wrapper" style="background-color: rgb(46, 52, 145);"><img _ngcontent-ng-c2113367764="" automation-id="trade-item-avatar" class="portfolio-avatar" src="https://etoro-cdn.etorostatic.com/market-avatars/1016/1016_2E3491_F7F7F7.svg" alt="DIS"><!----><!----></div>
                                            </et-portfolio-avatar>
                                            <div _ngcontent-ng-c2631752106="" class="et-flex-column et-flex-justify-center no-min-width">
                                                <div _ngcontent-ng-c2631752106="" automation-id="cd-public-portfolio-table-item-title" class="et-font-xs et-bold-font ellipsis"><!----> DIS </div><!----><!----><!---->
                                                <div _ngcontent-ng-c2631752106="" class="et-font-xxs et-color-dark-grey ellipsis ng-star-inserted">Walt Disney</div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                    <div _ngcontent-ng-c1812104698="" class="et-table-body-slot">
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-flex justify-end ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal ng-star-inserted"> Long </div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 5.96% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-negative et-font-s ng-star-inserted"> -36.26% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 3.67% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="">
                                                            <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-sell">
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">S</div>
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 92.07 </div>
                                                            </div><!----><!---->
                                                        </et-buy-sell-button></div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="" class="ng-star-inserted">
                                                        <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-buy">
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">B</div>
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 92.10 </div>
                                                        </div><!----><!---->
                                                    </et-buy-sell-button><!----><!----></div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                </div><!----><!---->
                            </div>
                            <div _ngcontent-ng-c1812104698="" automation-id="watchlist-grid-instruments-list" class="et-table-row clickable-row ng-star-inserted">
                                <div _ngcontent-ng-c1812104698="" class="et-table-row-main et-flex-align-center ng-star-inserted">
                                    <div _ngcontent-ng-c1812104698="" class="et-table-first-cell ng-star-inserted">
                                        <div _ngcontent-ng-c2631752106="" class="et-flex-align-center ng-star-inserted"><et-portfolio-avatar _ngcontent-ng-c2631752106="" class="et-avatar et-avatar-m et-margin-end-s no-shrink" _nghost-ng-c2113367764="">
                                                <div _ngcontent-ng-c2113367764="" class="portfolio-avatar-wrapper" style="background-color: rgb(45, 140, 255);"><img _ngcontent-ng-c2113367764="" automation-id="trade-item-avatar" class="portfolio-avatar" src="https://etoro-cdn.etorostatic.com/market-avatars/5958/5958_2D8CFF_F7F7F7.svg" alt="ZM"><!----><!----></div>
                                            </et-portfolio-avatar>
                                            <div _ngcontent-ng-c2631752106="" class="et-flex-column et-flex-justify-center no-min-width">
                                                <div _ngcontent-ng-c2631752106="" automation-id="cd-public-portfolio-table-item-title" class="et-font-xs et-bold-font ellipsis"><!----> ZM </div><!----><!----><!---->
                                                <div _ngcontent-ng-c2631752106="" class="et-font-xxs et-color-dark-grey ellipsis ng-star-inserted">Zoom Video Communications Inc</div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                    <div _ngcontent-ng-c1812104698="" class="et-table-body-slot">
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-flex justify-end ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal ng-star-inserted"> Long </div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 5.65% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-negative et-font-s ng-star-inserted"> -75.91% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 1.32% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="">
                                                            <div _ngcontent-ng-c1872382871="" class="prices short-label disabled disabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-sell">
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">S</div>
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 78.01 </div>
                                                            </div><!----><!---->
                                                        </et-buy-sell-button></div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="" class="ng-star-inserted">
                                                        <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-buy">
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">B</div>
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 78.03 </div>
                                                        </div><!----><!---->
                                                    </et-buy-sell-button><!----><!----></div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                </div><!----><!---->
                            </div>
                            <div _ngcontent-ng-c1812104698="" automation-id="watchlist-grid-instruments-list" class="et-table-row clickable-row ng-star-inserted">
                                <div _ngcontent-ng-c1812104698="" class="et-table-row-main et-flex-align-center ng-star-inserted">
                                    <div _ngcontent-ng-c1812104698="" class="et-table-first-cell ng-star-inserted">
                                        <div _ngcontent-ng-c2631752106="" class="et-flex-align-center ng-star-inserted"><et-portfolio-avatar _ngcontent-ng-c2631752106="" class="et-avatar et-avatar-m et-margin-end-s no-shrink" _nghost-ng-c2113367764="">
                                                <div _ngcontent-ng-c2113367764="" class="portfolio-avatar-wrapper" style="background-color: rgb(44, 136, 165);"><img _ngcontent-ng-c2113367764="" automation-id="trade-item-avatar" class="portfolio-avatar" src="https://etoro-cdn.etorostatic.com/market-avatars/4160/4160_2C88A5_F7F7F7.svg" alt="SWKS"><!----><!----></div>
                                            </et-portfolio-avatar>
                                            <div _ngcontent-ng-c2631752106="" class="et-flex-column et-flex-justify-center no-min-width">
                                                <div _ngcontent-ng-c2631752106="" automation-id="cd-public-portfolio-table-item-title" class="et-font-xs et-bold-font ellipsis"><!----> SWKS </div><!----><!----><!---->
                                                <div _ngcontent-ng-c2631752106="" class="et-font-xxs et-color-dark-grey ellipsis ng-star-inserted">Skyworks Solutions</div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                    <div _ngcontent-ng-c1812104698="" class="et-table-body-slot">
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-flex justify-end ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal ng-star-inserted"> Long </div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 5.51% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-negative et-font-s ng-star-inserted"> -60.02% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 2.13% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="">
                                                            <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-sell">
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">S</div>
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 66.12 </div>
                                                            </div><!----><!---->
                                                        </et-buy-sell-button></div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="" class="ng-star-inserted">
                                                        <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-buy">
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">B</div>
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 66.14 </div>
                                                        </div><!----><!---->
                                                    </et-buy-sell-button><!----><!----></div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                </div><!----><!---->
                            </div>
                            <div _ngcontent-ng-c1812104698="" automation-id="watchlist-grid-instruments-list" class="et-table-row clickable-row ng-star-inserted">
                                <div _ngcontent-ng-c1812104698="" class="et-table-row-main et-flex-align-center ng-star-inserted">
                                    <div _ngcontent-ng-c1812104698="" class="et-table-first-cell ng-star-inserted">
                                        <div _ngcontent-ng-c2631752106="" class="et-flex-align-center ng-star-inserted"><et-portfolio-avatar _ngcontent-ng-c2631752106="" class="et-avatar et-avatar-m et-margin-end-s no-shrink" _nghost-ng-c2113367764="">
                                                <div _ngcontent-ng-c2113367764="" class="portfolio-avatar-wrapper" style="background-color: rgb(44, 44, 44);"><img _ngcontent-ng-c2113367764="" automation-id="trade-item-avatar" class="portfolio-avatar" src="https://etoro-cdn.etorostatic.com/market-avatars/4398/4398_2C2C2C_F7F7F7.svg" alt="DOCU"><!----><!----></div>
                                            </et-portfolio-avatar>
                                            <div _ngcontent-ng-c2631752106="" class="et-flex-column et-flex-justify-center no-min-width">
                                                <div _ngcontent-ng-c2631752106="" automation-id="cd-public-portfolio-table-item-title" class="et-font-xs et-bold-font ellipsis"><!----> DOCU </div><!----><!----><!---->
                                                <div _ngcontent-ng-c2631752106="" class="et-font-xxs et-color-dark-grey ellipsis ng-star-inserted">DocuSign Inc</div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                    <div _ngcontent-ng-c1812104698="" class="et-table-body-slot">
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-flex justify-end ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal ng-star-inserted"> Long </div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 5.16% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-negative et-font-s ng-star-inserted"> -47.28% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 2.63% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="">
                                                            <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-sell">
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">S</div>
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 81.66 </div>
                                                            </div><!----><!---->
                                                        </et-buy-sell-button></div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="" class="ng-star-inserted">
                                                        <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-buy">
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">B</div>
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 81.69 </div>
                                                        </div><!----><!---->
                                                    </et-buy-sell-button><!----><!----></div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                </div><!----><!---->
                            </div>
                            <div _ngcontent-ng-c1812104698="" automation-id="watchlist-grid-instruments-list" class="et-table-row clickable-row ng-star-inserted">
                                <div _ngcontent-ng-c1812104698="" class="et-table-row-main et-flex-align-center ng-star-inserted">
                                    <div _ngcontent-ng-c1812104698="" class="et-table-first-cell ng-star-inserted">
                                        <div _ngcontent-ng-c2631752106="" class="et-flex-align-center ng-star-inserted"><et-portfolio-avatar _ngcontent-ng-c2631752106="" class="et-avatar et-avatar-m et-margin-end-s no-shrink" _nghost-ng-c2113367764="">
                                                <div _ngcontent-ng-c2113367764="" class="portfolio-avatar-wrapper" style="background-color: rgb(73, 77, 90);"><img _ngcontent-ng-c2113367764="" automation-id="trade-item-avatar" class="portfolio-avatar" src="https://etoro-cdn.etorostatic.com/market-avatars/1005/1005_494D5A_F7F7F7.svg" alt="AMZN"><!----><!----></div>
                                            </et-portfolio-avatar>
                                            <div _ngcontent-ng-c2631752106="" class="et-flex-column et-flex-justify-center no-min-width">
                                                <div _ngcontent-ng-c2631752106="" automation-id="cd-public-portfolio-table-item-title" class="et-font-xs et-bold-font ellipsis"><!----> AMZN </div><!----><!----><!---->
                                                <div _ngcontent-ng-c2631752106="" class="et-font-xxs et-color-dark-grey ellipsis ng-star-inserted">Amazon.com Inc</div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                    <div _ngcontent-ng-c1812104698="" class="et-table-body-slot">
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-flex justify-end ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal ng-star-inserted"> Long </div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 5.08% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-positive et-font-s ng-star-inserted"> 33.01% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 6.53% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="">
                                                            <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-sell">
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">S</div>
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 185.01 </div>
                                                            </div><!----><!---->
                                                        </et-buy-sell-button></div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="" class="ng-star-inserted">
                                                        <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-buy">
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">B</div>
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 185.03 </div>
                                                        </div><!----><!---->
                                                    </et-buy-sell-button><!----><!----></div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                </div><!----><!---->
                            </div>
                            <div _ngcontent-ng-c1812104698="" automation-id="watchlist-grid-instruments-list" class="et-table-row clickable-row ng-star-inserted">
                                <div _ngcontent-ng-c1812104698="" class="et-table-row-main et-flex-align-center ng-star-inserted">
                                    <div _ngcontent-ng-c1812104698="" class="et-table-first-cell ng-star-inserted">
                                        <div _ngcontent-ng-c2631752106="" class="et-flex-align-center ng-star-inserted"><et-portfolio-avatar _ngcontent-ng-c2631752106="" class="et-avatar et-avatar-m et-margin-end-s no-shrink" _nghost-ng-c2113367764="">
                                                <div _ngcontent-ng-c2113367764="" class="portfolio-avatar-wrapper" style="background-color: rgb(247, 247, 247);"><img _ngcontent-ng-c2113367764="" automation-id="trade-item-avatar" class="portfolio-avatar" src="https://etoro-cdn.etorostatic.com/market-avatars/1004/1004_F7F7F7_2C2C2C.svg" alt="MSFT"><!----><!----></div>
                                            </et-portfolio-avatar>
                                            <div _ngcontent-ng-c2631752106="" class="et-flex-column et-flex-justify-center no-min-width">
                                                <div _ngcontent-ng-c2631752106="" automation-id="cd-public-portfolio-table-item-title" class="et-font-xs et-bold-font ellipsis"><!----> MSFT </div><!----><!----><!---->
                                                <div _ngcontent-ng-c2631752106="" class="et-font-xxs et-color-dark-grey ellipsis ng-star-inserted">Microsoft</div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                    <div _ngcontent-ng-c1812104698="" class="et-table-body-slot">
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-flex justify-end ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal ng-star-inserted"> Long </div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 4.96% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-positive et-font-s ng-star-inserted"> 38.60% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 6.65% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="">
                                                            <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-sell">
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">S</div>
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 433.32 </div>
                                                            </div><!----><!---->
                                                        </et-buy-sell-button></div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="" class="ng-star-inserted">
                                                        <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-buy">
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">B</div>
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 433.40 </div>
                                                        </div><!----><!---->
                                                    </et-buy-sell-button><!----><!----></div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                </div><!----><!---->
                            </div>
                            <div _ngcontent-ng-c1812104698="" automation-id="watchlist-grid-instruments-list" class="et-table-row clickable-row ng-star-inserted">
                                <div _ngcontent-ng-c1812104698="" class="et-table-row-main et-flex-align-center ng-star-inserted">
                                    <div _ngcontent-ng-c1812104698="" class="et-table-first-cell ng-star-inserted">
                                        <div _ngcontent-ng-c2631752106="" class="et-flex-align-center ng-star-inserted"><et-portfolio-avatar _ngcontent-ng-c2631752106="" class="et-avatar et-avatar-m et-margin-end-s no-shrink" _nghost-ng-c2113367764="">
                                                <div _ngcontent-ng-c2113367764="" class="portfolio-avatar-wrapper" style="background-color: rgb(49, 131, 255);"><img _ngcontent-ng-c2113367764="" automation-id="trade-item-avatar" class="portfolio-avatar" src="https://etoro-cdn.etorostatic.com/market-avatars/1002/1002_3183FF_F7F7F7.svg" alt="GOOG"><!----><!----></div>
                                            </et-portfolio-avatar>
                                            <div _ngcontent-ng-c2631752106="" class="et-flex-column et-flex-justify-center no-min-width">
                                                <div _ngcontent-ng-c2631752106="" automation-id="cd-public-portfolio-table-item-title" class="et-font-xs et-bold-font ellipsis"><!----> GOOG </div><!----><!----><!---->
                                                <div _ngcontent-ng-c2631752106="" class="et-font-xxs et-color-dark-grey ellipsis ng-star-inserted">Alphabet</div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                    <div _ngcontent-ng-c1812104698="" class="et-table-body-slot">
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-flex justify-end ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal ng-star-inserted"> Long </div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 4.25% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-positive et-font-s ng-star-inserted"> 54.06% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 6.34% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="">
                                                            <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-sell">
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">S</div>
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 165.17 </div>
                                                            </div><!----><!---->
                                                        </et-buy-sell-button></div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="" class="ng-star-inserted">
                                                        <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-buy">
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">B</div>
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 165.19 </div>
                                                        </div><!----><!---->
                                                    </et-buy-sell-button><!----><!----></div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                </div><!----><!---->
                            </div>
                            <div _ngcontent-ng-c1812104698="" automation-id="watchlist-grid-instruments-list" class="et-table-row clickable-row ng-star-inserted">
                                <div _ngcontent-ng-c1812104698="" class="et-table-row-main et-flex-align-center ng-star-inserted">
                                    <div _ngcontent-ng-c1812104698="" class="et-table-first-cell ng-star-inserted">
                                        <div _ngcontent-ng-c2631752106="" class="et-flex-align-center ng-star-inserted"><et-portfolio-avatar _ngcontent-ng-c2631752106="" class="et-avatar et-avatar-m et-margin-end-s no-shrink" _nghost-ng-c2113367764="">
                                                <div _ngcontent-ng-c2113367764="" class="portfolio-avatar-wrapper" style="background-color: rgb(118, 185, 0);"><img _ngcontent-ng-c2113367764="" automation-id="trade-item-avatar" class="portfolio-avatar" src="https://etoro-cdn.etorostatic.com/market-avatars/1137/1137_76B900_F7F7F7.svg" alt="NVDA"><!----><!----></div>
                                            </et-portfolio-avatar>
                                            <div _ngcontent-ng-c2631752106="" class="et-flex-column et-flex-justify-center no-min-width">
                                                <div _ngcontent-ng-c2631752106="" automation-id="cd-public-portfolio-table-item-title" class="et-font-xs et-bold-font ellipsis"><!----> NVDA </div><!----><!----><!---->
                                                <div _ngcontent-ng-c2631752106="" class="et-font-xxs et-color-dark-grey ellipsis ng-star-inserted">NVIDIA Corporation</div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                    <div _ngcontent-ng-c1812104698="" class="et-table-body-slot">
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-flex justify-end ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal ng-star-inserted"> Long </div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 3.85% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-negative et-font-s ng-star-inserted"> -6.52% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 3.48% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="">
                                                            <div _ngcontent-ng-c1872382871="" class="prices short-label disabled disabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-sell">
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">S</div>
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 113.46 </div>
                                                            </div><!----><!---->
                                                        </et-buy-sell-button></div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="" class="ng-star-inserted">
                                                        <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-buy">
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">B</div>
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 113.47 </div>
                                                        </div><!----><!---->
                                                    </et-buy-sell-button><!----><!----></div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                </div><!----><!---->
                            </div>
                            <div _ngcontent-ng-c1812104698="" automation-id="watchlist-grid-instruments-list" class="et-table-row clickable-row ng-star-inserted">
                                <div _ngcontent-ng-c1812104698="" class="et-table-row-main et-flex-align-center ng-star-inserted">
                                    <div _ngcontent-ng-c1812104698="" class="et-table-first-cell ng-star-inserted">
                                        <div _ngcontent-ng-c2631752106="" class="et-flex-align-center ng-star-inserted"><et-portfolio-avatar _ngcontent-ng-c2631752106="" class="et-avatar et-avatar-m et-margin-end-s no-shrink" _nghost-ng-c2113367764="">
                                                <div _ngcontent-ng-c2113367764="" class="portfolio-avatar-wrapper" style="background-color: rgb(61, 144, 195);"><img _ngcontent-ng-c2113367764="" automation-id="trade-item-avatar" class="portfolio-avatar" src="https://etoro-cdn.etorostatic.com/market-avatars/4367/4367_3D90C3_F7F7F7.svg" alt="NCLH"><!----><!----></div>
                                            </et-portfolio-avatar>
                                            <div _ngcontent-ng-c2631752106="" class="et-flex-column et-flex-justify-center no-min-width">
                                                <div _ngcontent-ng-c2631752106="" automation-id="cd-public-portfolio-table-item-title" class="et-font-xs et-bold-font ellipsis"><!----> NCLH </div><!----><!----><!---->
                                                <div _ngcontent-ng-c2631752106="" class="et-font-xxs et-color-dark-grey ellipsis ng-star-inserted">Norwegian Cruise Line Holdings</div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                    <div _ngcontent-ng-c1812104698="" class="et-table-body-slot">
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-flex justify-end ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal ng-star-inserted"> Long </div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 3.68% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-negative et-font-s ng-star-inserted"> -29.37% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 2.52% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="">
                                                            <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-sell">
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">S</div>
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 17.26 </div>
                                                            </div><!----><!---->
                                                        </et-buy-sell-button></div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="" class="ng-star-inserted">
                                                        <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-buy">
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">B</div>
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 17.27 </div>
                                                        </div><!----><!---->
                                                    </et-buy-sell-button><!----><!----></div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                </div><!----><!---->
                            </div>
                            <div _ngcontent-ng-c1812104698="" automation-id="watchlist-grid-instruments-list" class="et-table-row clickable-row ng-star-inserted">
                                <div _ngcontent-ng-c1812104698="" class="et-table-row-main et-flex-align-center ng-star-inserted">
                                    <div _ngcontent-ng-c1812104698="" class="et-table-first-cell ng-star-inserted">
                                        <div _ngcontent-ng-c2631752106="" class="et-flex-align-center ng-star-inserted"><et-portfolio-avatar _ngcontent-ng-c2631752106="" class="et-avatar et-avatar-m et-margin-end-s no-shrink" _nghost-ng-c2113367764="">
                                                <div _ngcontent-ng-c2113367764="" class="portfolio-avatar-wrapper" style="background-color: rgb(255, 0, 175);"><img _ngcontent-ng-c2113367764="" automation-id="trade-item-avatar" class="portfolio-avatar" src="https://etoro-cdn.etorostatic.com/market-avatars/1183/1183_FF00AF_F7F7F7.svg" alt="LYFT"><!----><!----></div>
                                            </et-portfolio-avatar>
                                            <div _ngcontent-ng-c2631752106="" class="et-flex-column et-flex-justify-center no-min-width">
                                                <div _ngcontent-ng-c2631752106="" automation-id="cd-public-portfolio-table-item-title" class="et-font-xs et-bold-font ellipsis"><!----> LYFT </div><!----><!----><!---->
                                                <div _ngcontent-ng-c2631752106="" class="et-font-xxs et-color-dark-grey ellipsis ng-star-inserted">Lyft Inc.</div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                    <div _ngcontent-ng-c1812104698="" class="et-table-body-slot">
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-flex justify-end ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal ng-star-inserted"> Long </div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 3.19% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-negative et-font-s ng-star-inserted"> -74.35% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 0.79% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="">
                                                            <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-sell">
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">S</div>
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 12.89 </div>
                                                            </div><!----><!---->
                                                        </et-buy-sell-button></div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="" class="ng-star-inserted">
                                                        <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-buy">
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">B</div>
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 12.90 </div>
                                                        </div><!----><!---->
                                                    </et-buy-sell-button><!----><!----></div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                </div><!----><!---->
                            </div>
                            <div _ngcontent-ng-c1812104698="" automation-id="watchlist-grid-instruments-list" class="et-table-row clickable-row ng-star-inserted">
                                <div _ngcontent-ng-c1812104698="" class="et-table-row-main et-flex-align-center ng-star-inserted">
                                    <div _ngcontent-ng-c1812104698="" class="et-table-first-cell ng-star-inserted">
                                        <div _ngcontent-ng-c2631752106="" class="et-flex-align-center ng-star-inserted"><et-portfolio-avatar _ngcontent-ng-c2631752106="" class="et-avatar et-avatar-m et-margin-end-s no-shrink" _nghost-ng-c2113367764="">
                                                <div _ngcontent-ng-c2113367764="" class="portfolio-avatar-wrapper" style="background-color: rgb(211, 31, 42);"><img _ngcontent-ng-c2113367764="" automation-id="trade-item-avatar" class="portfolio-avatar" src="https://etoro-cdn.etorostatic.com/market-avatars/4483/4483_D31F2A_F7F7F7.svg" alt="PDD"><!----><!----></div>
                                            </et-portfolio-avatar>
                                            <div _ngcontent-ng-c2631752106="" class="et-flex-column et-flex-justify-center no-min-width">
                                                <div _ngcontent-ng-c2631752106="" automation-id="cd-public-portfolio-table-item-title" class="et-font-xs et-bold-font ellipsis"><!----> PDD </div><!----><!----><!---->
                                                <div _ngcontent-ng-c2631752106="" class="et-font-xxs et-color-dark-grey ellipsis ng-star-inserted">PDD Holdings Inc-ADR</div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                    <div _ngcontent-ng-c1812104698="" class="et-table-body-slot">
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-flex justify-end ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal ng-star-inserted"> Long </div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 3.18% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-positive et-font-s ng-star-inserted"> 10.95% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 3.42% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="">
                                                            <div _ngcontent-ng-c1872382871="" class="prices short-label disabled disabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-sell">
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">S</div>
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 111.31 </div>
                                                            </div><!----><!---->
                                                        </et-buy-sell-button></div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="" class="ng-star-inserted">
                                                        <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-buy">
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">B</div>
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 111.32 </div>
                                                        </div><!----><!---->
                                                    </et-buy-sell-button><!----><!----></div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                </div><!----><!---->
                            </div>
                            <div _ngcontent-ng-c1812104698="" automation-id="watchlist-grid-instruments-list" class="et-table-row clickable-row ng-star-inserted">
                                <div _ngcontent-ng-c1812104698="" class="et-table-row-main et-flex-align-center ng-star-inserted">
                                    <div _ngcontent-ng-c1812104698="" class="et-table-first-cell ng-star-inserted">
                                        <div _ngcontent-ng-c2631752106="" class="et-flex-align-center ng-star-inserted"><et-portfolio-avatar _ngcontent-ng-c2631752106="" class="et-avatar et-avatar-m et-margin-end-s no-shrink" _nghost-ng-c2113367764="">
                                                <div _ngcontent-ng-c2113367764="" class="portfolio-avatar-wrapper" style="background-color: rgb(0, 108, 182);"><img _ngcontent-ng-c2113367764="" automation-id="trade-item-avatar" class="portfolio-avatar" src="https://etoro-cdn.etorostatic.com/market-avatars/2339/2339_006CB6_F7F7F7.svg" alt="0700.HK"><!----><!----></div>
                                            </et-portfolio-avatar>
                                            <div _ngcontent-ng-c2631752106="" class="et-flex-column et-flex-justify-center no-min-width">
                                                <div _ngcontent-ng-c2631752106="" automation-id="cd-public-portfolio-table-item-title" class="et-font-xs et-bold-font ellipsis"><!----> 0700.HK </div><!----><!----><!---->
                                                <div _ngcontent-ng-c2631752106="" class="et-font-xxs et-color-dark-grey ellipsis ng-star-inserted">Tencent</div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                    <div _ngcontent-ng-c1812104698="" class="et-table-body-slot">
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-flex justify-end ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal ng-star-inserted"> Long </div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 2.99% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-positive et-font-s ng-star-inserted"> 0.53% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 2.90% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="">
                                                            <div _ngcontent-ng-c1872382871="" class="prices short-label disabled disabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-sell">
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">S</div>
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 490.60 </div>
                                                            </div><!----><!---->
                                                        </et-buy-sell-button></div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="" class="ng-star-inserted">
                                                        <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-buy">
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">B</div>
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 491.00 </div>
                                                        </div><!----><!---->
                                                    </et-buy-sell-button><!----><!----></div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                </div><!----><!---->
                            </div>
                            <div _ngcontent-ng-c1812104698="" automation-id="watchlist-grid-instruments-list" class="et-table-row clickable-row ng-star-inserted">
                                <div _ngcontent-ng-c1812104698="" class="et-table-row-main et-flex-align-center ng-star-inserted">
                                    <div _ngcontent-ng-c1812104698="" class="et-table-first-cell ng-star-inserted">
                                        <div _ngcontent-ng-c2631752106="" class="et-flex-align-center ng-star-inserted"><et-portfolio-avatar _ngcontent-ng-c2631752106="" class="et-avatar et-avatar-m et-margin-end-s no-shrink" _nghost-ng-c2113367764="">
                                                <div _ngcontent-ng-c2113367764="" class="portfolio-avatar-wrapper" style="background-color: rgb(255, 103, 0);"><img _ngcontent-ng-c2113367764="" automation-id="trade-item-avatar" class="portfolio-avatar" src="https://etoro-cdn.etorostatic.com/market-avatars/1180/1180_FF6700_F7F7F7.svg" alt="1810.HK"><!----><!----></div>
                                            </et-portfolio-avatar>
                                            <div _ngcontent-ng-c2631752106="" class="et-flex-column et-flex-justify-center no-min-width">
                                                <div _ngcontent-ng-c2631752106="" automation-id="cd-public-portfolio-table-item-title" class="et-font-xs et-bold-font ellipsis"><!----> 1810.HK </div><!----><!----><!---->
                                                <div _ngcontent-ng-c2631752106="" class="et-font-xxs et-color-dark-grey ellipsis ng-star-inserted">Xiaomi Corp</div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                    <div _ngcontent-ng-c1812104698="" class="et-table-body-slot">
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-flex justify-end ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal ng-star-inserted"> Long </div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 2.77% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-positive et-font-s ng-star-inserted"> 85.13% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 4.96% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="">
                                                            <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-sell">
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">S</div>
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 50.10 </div>
                                                            </div><!----><!---->
                                                        </et-buy-sell-button></div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="" class="ng-star-inserted">
                                                        <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-buy">
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">B</div>
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 50.15 </div>
                                                        </div><!----><!---->
                                                    </et-buy-sell-button><!----><!----></div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                </div><!----><!---->
                            </div>
                            <div _ngcontent-ng-c1812104698="" automation-id="watchlist-grid-instruments-list" class="et-table-row clickable-row ng-star-inserted">
                                <div _ngcontent-ng-c1812104698="" class="et-table-row-main et-flex-align-center ng-star-inserted">
                                    <div _ngcontent-ng-c1812104698="" class="et-table-first-cell ng-star-inserted">
                                        <div _ngcontent-ng-c2631752106="" class="et-flex-align-center ng-star-inserted"><et-portfolio-avatar _ngcontent-ng-c2631752106="" class="et-avatar et-avatar-m et-margin-end-s no-shrink" _nghost-ng-c2113367764="">
                                                <div _ngcontent-ng-c2113367764="" class="portfolio-avatar-wrapper" style="background-color: rgb(247, 247, 247);"><img _ngcontent-ng-c2113367764="" automation-id="trade-item-avatar" class="portfolio-avatar" src="https://etoro-cdn.etorostatic.com/market-avatars/1451/1451_F7F7F7_2C2C2C.svg" alt="AAL"><!----><!----></div>
                                            </et-portfolio-avatar>
                                            <div _ngcontent-ng-c2631752106="" class="et-flex-column et-flex-justify-center no-min-width">
                                                <div _ngcontent-ng-c2631752106="" automation-id="cd-public-portfolio-table-item-title" class="et-font-xs et-bold-font ellipsis"><!----> AAL </div><!----><!----><!---->
                                                <div _ngcontent-ng-c2631752106="" class="et-font-xxs et-color-dark-grey ellipsis ng-star-inserted">American Airlines Group Inc</div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                    <div _ngcontent-ng-c1812104698="" class="et-table-body-slot">
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-flex justify-end ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal ng-star-inserted"> Long </div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 2.61% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-negative et-font-s ng-star-inserted"> -49.22% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 1.28% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="">
                                                            <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-sell">
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">S</div>
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 10.44 </div>
                                                            </div><!----><!---->
                                                        </et-buy-sell-button></div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="" class="ng-star-inserted">
                                                        <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-buy">
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">B</div>
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 10.45 </div>
                                                        </div><!----><!---->
                                                    </et-buy-sell-button><!----><!----></div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                </div><!----><!---->
                            </div>
                            <div _ngcontent-ng-c1812104698="" automation-id="watchlist-grid-instruments-list" class="et-table-row clickable-row ng-star-inserted">
                                <div _ngcontent-ng-c1812104698="" class="et-table-row-main et-flex-align-center ng-star-inserted">
                                    <div _ngcontent-ng-c1812104698="" class="et-table-first-cell ng-star-inserted">
                                        <div _ngcontent-ng-c2631752106="" class="et-flex-align-center ng-star-inserted"><et-portfolio-avatar _ngcontent-ng-c2631752106="" class="et-avatar et-avatar-m et-margin-end-s no-shrink" _nghost-ng-c2113367764="">
                                                <div _ngcontent-ng-c2113367764="" class="portfolio-avatar-wrapper" style="background-color: rgb(73, 77, 90);"><img _ngcontent-ng-c2113367764="" automation-id="trade-item-avatar" class="portfolio-avatar" src="https://etoro-cdn.etorostatic.com/market-avatars/1001/1001_494D5A_F7F7F7.svg" alt="AAPL"><!----><!----></div>
                                            </et-portfolio-avatar>
                                            <div _ngcontent-ng-c2631752106="" class="et-flex-column et-flex-justify-center no-min-width">
                                                <div _ngcontent-ng-c2631752106="" automation-id="cd-public-portfolio-table-item-title" class="et-font-xs et-bold-font ellipsis"><!----> AAPL </div><!----><!----><!---->
                                                <div _ngcontent-ng-c2631752106="" class="et-font-xxs et-color-dark-grey ellipsis ng-star-inserted">Apple</div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                    <div _ngcontent-ng-c1812104698="" class="et-table-body-slot">
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-flex justify-end ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal ng-star-inserted"> Long </div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 2.25% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-positive et-font-s ng-star-inserted"> 39.90% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 3.05% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="">
                                                            <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-sell">
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">S</div>
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 198.47 </div>
                                                            </div><!----><!---->
                                                        </et-buy-sell-button></div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="" class="ng-star-inserted">
                                                        <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-buy">
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">B</div>
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 198.48 </div>
                                                        </div><!----><!---->
                                                    </et-buy-sell-button><!----><!----></div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                </div><!----><!---->
                            </div>
                            <div _ngcontent-ng-c1812104698="" automation-id="watchlist-grid-instruments-list" class="et-table-row clickable-row ng-star-inserted">
                                <div _ngcontent-ng-c1812104698="" class="et-table-row-main et-flex-align-center ng-star-inserted">
                                    <div _ngcontent-ng-c1812104698="" class="et-table-first-cell ng-star-inserted">
                                        <div _ngcontent-ng-c2631752106="" class="et-flex-align-center ng-star-inserted"><et-portfolio-avatar _ngcontent-ng-c2631752106="" class="et-avatar et-avatar-m et-margin-end-s no-shrink" _nghost-ng-c2113367764="">
                                                <div _ngcontent-ng-c2113367764="" class="portfolio-avatar-wrapper" style="background-color: rgb(247, 247, 247);"><img _ngcontent-ng-c2113367764="" automation-id="trade-item-avatar" class="portfolio-avatar" src="https://etoro-cdn.etorostatic.com/market-avatars/5609/5609_F7F7F7_2C2C2C.svg" alt="DOYU"><!----><!----></div>
                                            </et-portfolio-avatar>
                                            <div _ngcontent-ng-c2631752106="" class="et-flex-column et-flex-justify-center no-min-width">
                                                <div _ngcontent-ng-c2631752106="" automation-id="cd-public-portfolio-table-item-title" class="et-font-xs et-bold-font ellipsis"><!----> DOYU </div><!----><!----><!---->
                                                <div _ngcontent-ng-c2631752106="" class="et-font-xxs et-color-dark-grey ellipsis ng-star-inserted">Douyu -ADR</div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                    <div _ngcontent-ng-c1812104698="" class="et-table-body-slot">
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-flex justify-end ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal ng-star-inserted"> Long </div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 1.96% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-negative et-font-s ng-star-inserted"> -75.61% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 0.46% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="">
                                                            <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-sell">
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">S</div>
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 7.63 </div>
                                                            </div><!----><!---->
                                                        </et-buy-sell-button></div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="" class="ng-star-inserted">
                                                        <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-buy">
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">B</div>
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 7.66 </div>
                                                        </div><!----><!---->
                                                    </et-buy-sell-button><!----><!----></div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                </div><!----><!---->
                            </div>
                            <div _ngcontent-ng-c1812104698="" automation-id="watchlist-grid-instruments-list" class="et-table-row clickable-row ng-star-inserted">
                                <div _ngcontent-ng-c1812104698="" class="et-table-row-main et-flex-align-center ng-star-inserted">
                                    <div _ngcontent-ng-c1812104698="" class="et-table-first-cell ng-star-inserted">
                                        <div _ngcontent-ng-c2631752106="" class="et-flex-align-center ng-star-inserted"><et-portfolio-avatar _ngcontent-ng-c2631752106="" class="et-avatar et-avatar-m et-margin-end-s no-shrink" _nghost-ng-c2113367764="">
                                                <div _ngcontent-ng-c2113367764="" class="portfolio-avatar-wrapper" style="background-color: rgb(204, 9, 47);"><img _ngcontent-ng-c2113367764="" automation-id="trade-item-avatar" class="portfolio-avatar" src="https://etoro-cdn.etorostatic.com/market-avatars/4236/4236_CC092F_F7F7F7.svg" alt="AVGO"><!----><!----></div>
                                            </et-portfolio-avatar>
                                            <div _ngcontent-ng-c2631752106="" class="et-flex-column et-flex-justify-center no-min-width">
                                                <div _ngcontent-ng-c2631752106="" automation-id="cd-public-portfolio-table-item-title" class="et-font-xs et-bold-font ellipsis"><!----> AVGO </div><!----><!----><!---->
                                                <div _ngcontent-ng-c2631752106="" class="et-font-xxs et-color-dark-grey ellipsis ng-star-inserted">Broadcom Inc</div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                    <div _ngcontent-ng-c1812104698="" class="et-table-body-slot">
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-flex justify-end ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal ng-star-inserted"> Long </div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 1.59% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-negative et-font-s ng-star-inserted"> -0.17% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 1.54% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="">
                                                            <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-sell">
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">S</div>
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 200.09 </div>
                                                            </div><!----><!---->
                                                        </et-buy-sell-button></div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="" class="ng-star-inserted">
                                                        <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-buy">
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">B</div>
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 200.13 </div>
                                                        </div><!----><!---->
                                                    </et-buy-sell-button><!----><!----></div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                </div><!----><!---->
                            </div>
                            <div _ngcontent-ng-c1812104698="" automation-id="watchlist-grid-instruments-list" class="et-table-row clickable-row ng-star-inserted">
                                <div _ngcontent-ng-c1812104698="" class="et-table-row-main et-flex-align-center ng-star-inserted">
                                    <div _ngcontent-ng-c1812104698="" class="et-table-first-cell ng-star-inserted">
                                        <div _ngcontent-ng-c2631752106="" class="et-flex-align-center ng-star-inserted"><et-portfolio-avatar _ngcontent-ng-c2631752106="" class="et-avatar et-avatar-m et-margin-end-s no-shrink" _nghost-ng-c2113367764="">
                                                <div _ngcontent-ng-c2113367764="" class="portfolio-avatar-wrapper" style="background-color: rgb(106, 199, 70);"><img _ngcontent-ng-c2113367764="" automation-id="trade-item-avatar" class="portfolio-avatar" src="https://etoro-cdn.etorostatic.com/market-avatars/1187/1187_6AC746_F7F7F7.svg" alt="BYND"><!----><!----></div>
                                            </et-portfolio-avatar>
                                            <div _ngcontent-ng-c2631752106="" class="et-flex-column et-flex-justify-center no-min-width">
                                                <div _ngcontent-ng-c2631752106="" automation-id="cd-public-portfolio-table-item-title" class="et-font-xs et-bold-font ellipsis"><!----> BYND </div><!----><!----><!---->
                                                <div _ngcontent-ng-c2631752106="" class="et-font-xxs et-color-dark-grey ellipsis ng-star-inserted">Beyond Meat Inc.</div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                    <div _ngcontent-ng-c1812104698="" class="et-table-body-slot">
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-flex justify-end ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal ng-star-inserted"> Long </div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 0.96% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-negative et-font-s ng-star-inserted"> -83.29% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 0.15% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="">
                                                            <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-sell">
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">S</div>
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 2.52 </div>
                                                            </div><!----><!---->
                                                        </et-buy-sell-button></div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="" class="ng-star-inserted">
                                                        <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-buy">
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">B</div>
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 2.53 </div>
                                                        </div><!----><!---->
                                                    </et-buy-sell-button><!----><!----></div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                </div><!----><!---->
                            </div>
                            <div _ngcontent-ng-c1812104698="" automation-id="watchlist-grid-instruments-list" class="et-table-row clickable-row ng-star-inserted">
                                <div _ngcontent-ng-c1812104698="" class="et-table-row-main et-flex-align-center ng-star-inserted">
                                    <div _ngcontent-ng-c1812104698="" class="et-table-first-cell ng-star-inserted">
                                        <div _ngcontent-ng-c2631752106="" class="et-flex-align-center ng-star-inserted"><et-portfolio-avatar _ngcontent-ng-c2631752106="" class="et-avatar et-avatar-m et-margin-end-s no-shrink" _nghost-ng-c2113367764="">
                                                <div _ngcontent-ng-c2113367764="" class="portfolio-avatar-wrapper" style="background-color: rgb(247, 247, 247);"><img _ngcontent-ng-c2113367764="" automation-id="trade-item-avatar" class="portfolio-avatar" src="https://etoro-cdn.etorostatic.com/market-avatars/2342/2342_F7F7F7_2C2C2C.svg" alt="0941.HK"><!----><!----></div>
                                            </et-portfolio-avatar>
                                            <div _ngcontent-ng-c2631752106="" class="et-flex-column et-flex-justify-center no-min-width">
                                                <div _ngcontent-ng-c2631752106="" automation-id="cd-public-portfolio-table-item-title" class="et-font-xs et-bold-font ellipsis"><!----> 0941.HK </div><!----><!----><!---->
                                                <div _ngcontent-ng-c2631752106="" class="et-font-xxs et-color-dark-grey ellipsis ng-star-inserted">China Mobile</div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                    <div _ngcontent-ng-c1812104698="" class="et-table-body-slot">
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-flex justify-end ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal ng-star-inserted"> Long </div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 0.92% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-positive et-font-s ng-star-inserted"> 38.72% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 1.22% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="">
                                                            <div _ngcontent-ng-c1872382871="" class="prices short-label disabled disabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-sell">
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">S</div>
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 83.05 </div>
                                                            </div><!----><!---->
                                                        </et-buy-sell-button></div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="" class="ng-star-inserted">
                                                        <div _ngcontent-ng-c1872382871="" class="prices short-label disabled disabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-buy">
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">B</div>
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 83.10 </div>
                                                        </div><!----><!---->
                                                    </et-buy-sell-button><!----><!----></div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                </div><!----><!---->
                            </div>
                            <div _ngcontent-ng-c1812104698="" automation-id="watchlist-grid-instruments-list" class="et-table-row clickable-row ng-star-inserted">
                                <div _ngcontent-ng-c1812104698="" class="et-table-row-main et-flex-align-center ng-star-inserted">
                                    <div _ngcontent-ng-c1812104698="" class="et-table-first-cell ng-star-inserted">
                                        <div _ngcontent-ng-c2631752106="" class="et-flex-align-center ng-star-inserted"><et-portfolio-avatar _ngcontent-ng-c2631752106="" class="et-avatar et-avatar-m et-margin-end-s no-shrink" _nghost-ng-c2113367764="">
                                                <div _ngcontent-ng-c2113367764="" class="portfolio-avatar-wrapper" style="background-color: rgb(44, 44, 44);"><img _ngcontent-ng-c2113367764="" automation-id="trade-item-avatar" class="portfolio-avatar" src="https://etoro-cdn.etorostatic.com/market-avatars/2394/2394_2C2C2C_F7F7F7.svg" alt="03690.HK"><!----><!----></div>
                                            </et-portfolio-avatar>
                                            <div _ngcontent-ng-c2631752106="" class="et-flex-column et-flex-justify-center no-min-width">
                                                <div _ngcontent-ng-c2631752106="" automation-id="cd-public-portfolio-table-item-title" class="et-font-xs et-bold-font ellipsis"><!----> 03690.HK </div><!----><!----><!---->
                                                <div _ngcontent-ng-c2631752106="" class="et-font-xxs et-color-dark-grey ellipsis ng-star-inserted">Meituan Class B</div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                    <div _ngcontent-ng-c1812104698="" class="et-table-body-slot">
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-flex justify-end ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal ng-star-inserted"> Long </div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 0% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 0% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="et-font-weight-normal et-flex justify-end et-font-s ng-star-inserted"> 0.08% </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted">
                                                    <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="">
                                                            <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-sell">
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">S</div>
                                                                <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 139.00 </div>
                                                            </div><!----><!---->
                                                        </et-buy-sell-button></div><!---->
                                                </div><!---->
                                            </div>
                                        </div>
                                        <div _ngcontent-ng-c1812104698="" class="et-table-cell ng-star-inserted">
                                            <div _ngcontent-ng-c1812104698="" class="table-info et-table-info">
                                                <div _ngcontent-ng-c2631752106="" class="ng-star-inserted"><et-buy-sell-button _ngcontent-ng-c2631752106="" _nghost-ng-c1872382871="" class="ng-star-inserted">
                                                        <div _ngcontent-ng-c1872382871="" class="prices short-label enabled-trade-button ng-star-inserted" automation-id="buy-sell-button-container-buy">
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-title" class="trade-button-title">B</div>
                                                            <div _ngcontent-ng-c1872382871="" automation-id="buy-sell-button-rate-value" class="price"> 139.10 </div>
                                                        </div><!----><!---->
                                                    </et-buy-sell-button><!----><!----></div><!---->
                                            </div>
                                        </div><!---->
                                    </div><!---->
                                </div><!----><!---->
                            </div><!----><et-in-view-port-loader _ngcontent-ng-c1812104698="" _nghost-ng-c3873841551="" hidden="">
                                <div _ngcontent-ng-c3873841551="" etinviewport="" class="content-loader et-flex-center" style="background-color: var(--neutral-secondary-bg);">
                                    <div _ngcontent-ng-c3873841551="" class="loader-wrapper"></div>
                                </div>
                            </et-in-view-port-loader>
                        </div>
                    </et-table>
                    <div _ngcontent-ng-c2631752106="" class="et-flex-between et-flex-align-center et-padding-m et-bg-white">
                        <div _ngcontent-ng-c2631752106="" automation-id="cd-public-portfolio-list-balance" class="et-bold-font"> Balance </div>
                        <div _ngcontent-ng-c2631752106="" class="align-end et-flex-column">
                            <div _ngcontent-ng-c2631752106="" class="et-font-s">5.90%</div>
                            <div _ngcontent-ng-c2631752106="" automation-id="cd-public-portfolio-list-balance-label" class="et-font-xs et-color-dark-grey"> Balance </div>
                        </div>
                    </div><!---->
                </et-public-portfolio-overview-list><!----><!----><!----></et-public-portfolio-overview><!----><!----><!----><!----><!----><!----><!----><!----><!----><!----><!----><!----></et-public-portfolio><!----><!----><!----><!----><!----><!----><!----><!----><!----><!---->
    </div><!----><!----><!----><!----><!----><!---->
</et-user>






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
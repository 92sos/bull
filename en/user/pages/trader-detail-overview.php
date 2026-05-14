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

<et-user _nghost-ng-c2221439911="" class="ng-star-inserted">
    <et-copy-button _ngcontent-ng-c2221439911="" automation-id="fl-copy-button"
        class="hidden-copy-button ng-star-inserted" _nghost-ng-c4186398575=""><button _ngcontent-ng-c4186398575=""
            automation-id="copy-button-execution"
            class="et-copy-button ets-button-basic ets-button-primary ets-button-small"> Copy
        </button></et-copy-button>
    <div _ngcontent-ng-c2221439911="" etuilayoutpagescroll=""
        class="et-main-user-page-layout-container rtl-responsive overflow-scroll et-layout-scrollable-page ng-star-inserted">
        <a _ngcontent-ng-c2221439911="" class="user-top-anchor"></a>
        <!---->
        <!---->
        <div _ngcontent-ng-c2221439911="" class="et-user-header-wrapper ng-star-inserted">
            <et-user-header _ngcontent-ng-c2221439911="" _nghost-ng-c3884472482=""
                class="ng-tns-c3884472482-231 ng-star-inserted">
                <header _ngcontent-ng-c3884472482="" automation-id="user-head-wrapp"
                    class="user-header-container et-bg-white ng-tns-c3884472482-231">
                    <div _ngcontent-ng-c3884472482="" class="user-header-content-wrapper ng-tns-c3884472482-231">
                        <et-breadcrumbs _ngcontent-ng-c3884472482="" isnewdesign="true"
                            automation-id="user-header-breadcrumbs" _nghost-ng-c4029640666=""
                            class="ng-tns-c3884472482-231 ng-star-inserted">
                            <ul _ngcontent-ng-c4029640666="" itemscope="" itemtype="http://schema.org/BreadcrumbList"
                                automation-id="user-head-breadcrumbs" class="head-breadcrumbs new-design">
                                <li _ngcontent-ng-c4029640666="" itemprop="itemListElement" itemscope=""
                                    itemtype="http://schema.org/ListItem" class="crumb-item ng-star-inserted"><a
                                        _ngcontent-ng-c4029640666="" itemprop="item" class="crumb ng-star-inserted"
                                        href="./discover-copytrader.php" automation-id="breadcrumbs-name-people"><span
                                            _ngcontent-ng-c4029640666="" itemprop="name">Traders</span></a>
                                    <!---->
                                    <!---->
                                    <meta _ngcontent-ng-c4029640666="" itemprop="position" content="1">
                                </li>
                            
                                <li _ngcontent-ng-c4029640666="" itemprop="itemListElement" itemscope=""
                                    itemtype="http://schema.org/ListItem" class="crumb-item ng-star-inserted"><a
                                        _ngcontent-ng-c4029640666="" itemprop="item" class="crumb ng-star-inserted"
                                        href="./trader-detail-overview.php"
                                        automation-id="breadcrumbs-name-<?php echo $rvw['username']; ?>"><span _ngcontent-ng-c4029640666=""
                                            itemprop="name">@<?php echo $rvw['username']; ?></span></a>
                                    <!---->
                                    <!---->
                                    <meta _ngcontent-ng-c4029640666="" itemprop="position" content="3">
                                </li>
                                <!---->
                            </ul>
                        </et-breadcrumbs>
                        <!---->
                        <div _ngcontent-ng-c3884472482=""
                            class="user-header-content et-flex-between ng-tns-c3884472482-231">
                            <div _ngcontent-ng-c3884472482=""
                                class="user-info-container et-flex-between ng-tns-c3884472482-231">
                                <div _ngcontent-ng-c3884472482="" class="user-avatar ng-tns-c3884472482-231"><img
                                        _ngcontent-ng-c3884472482="" automation-id="user-head-add-photo-button"
                                        class="et-avatar et-avatar-xl ng-tns-c3884472482-231"
                                        src="./assetsportfolio/<?php echo $rvw['image']; ?>"
                                        alt="<?php echo $rvw['name']; ?>">
                                    <!---->
                                </div>
                                <div _ngcontent-ng-c3884472482=""
                                    class="user-information et-flex-column et-flex-justify-center ng-tns-c3884472482-231">
                                    <div _ngcontent-ng-c3884472482=""
                                        class="user-name-container et-flex-align-center et-font-xs ng-tns-c3884472482-231 bigger-name ng-star-inserted">
                                        <span _ngcontent-ng-c3884472482="" automation-id="user-header-full-name"
                                            class="user-full-name ets-bold ng-tns-c3884472482-231 ets-title-main ng-star-inserted"><?php echo $rvw['name']; ?> </span>
                                        <!---->
                                        <!---->
                                        <!---->
                                        <!---->
                                        <div _ngcontent-ng-c3884472482="" automation-id="user-header-pi-user-icon-star"
                                            class="star-icon-container ng-tns-c3884472482-231 ng-star-inserted">
                                            <et-pi-level-star _ngcontent-ng-c3884472482=""
                                                class="ng-tns-c3884472482-231" _nghost-ng-c4250290943="">
                                                <div _ngcontent-ng-c4250290943=""
                                                    class="pi-level-star pi-level-star--5 ng-star-inserted"><svg
                                                        _ngcontent-ng-c4250290943="" xmlns="http://www.w3.org/2000/svg"
                                                        width="16" height="15" viewBox="0 0 16 15">
                                                        <path _ngcontent-ng-c4250290943="" fill-rule="evenodd"
                                                            d="M200 12L195.298 14.472 196.196 9.236 192.392 5.528 197.649 4.764 200 0 202.351 4.764 207.608 5.528 203.804 9.236 204.702 14.472z"
                                                            transform="translate(-192)"></path>
                                                    </svg>
                                                
                                                <br>
                                                    
                                                
                                                </div>
                                                <!---->
                                            </et-pi-level-star>
                                        </div>
                                        <!---->
                                        <!---->
                                        <!---->
                                        <!---->
                                    </div><span _ngcontent-ng-c3884472482="" automation-id="user-header-username"
                                        class="user-name ng-tns-c3884472482-231 ets-plain-text ng-star-inserted"> @<?php echo $rvw['username']; ?>

                                    </span>
                                    <!---->
                                    <!---->
                                    <!---->
                                    <!---->
                                </div>
                            </div>
                            <div _ngcontent-ng-c3884472482=""
                                class="action-buttons et-flex-center ng-tns-c3884472482-231">

                              
                              
                              
                              
                              
                              
                              
                              
                              <?php
$ret = mysqli_query($db, "
    SELECT * FROM copy_trading_log 
    WHERE email = '".$userDetail['email']."' 
    AND copy_trading_log.status = 'Copying' 
    AND copy_trading_log.channel = '$trx' 
    ORDER BY id DESC 
    LIMIT 1
");

$num = mysqli_num_rows($ret);
if ($num > 0) {
    $row = mysqli_fetch_array($ret);

    // Now check for ongoing trade
    $tradeCheck = mysqli_query($db, "
        SELECT * FROM tradelogcl 
        WHERE email = '".$userDetail['email']."' 
        AND tradelogcl.trade_status = 'On Going' 
        AND tradelogcl.channel_id = '$trx' 
        ORDER BY id DESC 
        LIMIT 1
    ");

    $tradeNum = mysqli_num_rows($tradeCheck);
    if ($tradeNum > 0) {
        
        
        ?>
        
      
        
        
               <a >

                                    <et-copy-button _ngcontent-ng-c3884472482=""
                                        automation-id="user-page-copy-button-container" btnclass="ets-button-big"
                                        _nghost-ng-c4186398575="" class="ng-tns-c3884472482-231 ng-star-inserted">
                                        <button _ngcontent-ng-c4186398575="" automation-id="copy-button-execution"
                                            class="et-copy-button ets-button-basic ets-button-big ets-button-primary">
                                            
                                            
                                            Copying
                                        </button>
                                    </et-copy-button>
                                </a>
                                
        
        <?php
        
    } else {
       
       
       ?>
       
      	<form method="POST" action="stopcopytrading">
										    
										    <input type="hidden" value="<?php echo $rvw['channel_id']; ?>" name="channel_id">
										    
										    
										     <input type="hidden" value="<?php echo $row['trx']; ?>" name="copyingtrx">
										    
									
										
										 

                                    <et-copy-button _ngcontent-ng-c3884472482=""
                                        automation-id="user-page-copy-button-container" btnclass="ets-button-big"
                                        _nghost-ng-c4186398575="" class="ng-tns-c3884472482-231 ng-star-inserted">
                                      
                                        <button type="submit" name="endcopy" _ngcontent-ng-c4186398575="" automation-id="copy-button-execution"
                                            class="et-copy-button ets-button-basic ets-button-big ets-button-primary">
                                            
                                            
                                            UnCopy Trader
                                        </button>
                                        
                                        
                                        </form>
                                        
                                        
                                    </et-copy-button>
                            
                                
                                
                                
                                
        
        
    <?php
    }
} else {
  
  ?>
  
    
   
               <a href="./copy-a-trader.php?trx=<?php echo $rvw['channel_id']; ?>">

                                    <et-copy-button _ngcontent-ng-c3884472482=""
                                        automation-id="user-page-copy-button-container" btnclass="ets-button-big"
                                        _nghost-ng-c4186398575="" class="ng-tns-c3884472482-231 ng-star-inserted">
                                        <button _ngcontent-ng-c4186398575="" automation-id="copy-button-execution"
                                            class="et-copy-button ets-button-basic ets-button-big ets-button-primary">
                                            
                                            
                                            Copy this trader
                                        </button>
                                    </et-copy-button>
                                </a>
                                
    
    <?php
}
?>

                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                              
                                <!---->
                                <!---->
                                <!---->
                                <!---->
                              
                                <!---->
                                <!---->
                            </div>
                        </div>
                    </div>
                </header>
                <!---->
                <!---->
                <!---->
            </et-user-header>
        </div>
        <!---->
        <!---->
        <div _ngcontent-ng-c2221439911="" class="et-tabs-container">
            <et-tabs _ngcontent-ng-c2221439911="" _nghost-ng-c183670752="">
                <div _ngcontent-ng-c183670752="" class="tabs-slot-container start-slot ng-star-inserted">
                    <et-tabs-start-slot _ngcontent-ng-c2221439911="" class="tab-slot ng-star-inserted"
                        _nghost-ng-c1322230657="" style="">
                        <div _ngcontent-ng-c2221439911="" class="user-tabs-slot">
                            <et-avatar _ngcontent-ng-c2221439911="" automation-id="user-page-collapsed-avatar"
                                _nghost-ng-c258238721=""><a _ngcontent-ng-c258238721=""
                                    class="avatar-ph ng-star-inserted" href="./trader-detail-overview.php"><img
                                        _ngcontent-ng-c258238721="" loading="lazy" class="avatar"
                                        src="./assetsportfolio/<?php echo $rvw['image']; ?>"
                                        alt="<?php echo $rvw['name']; ?>"><span _ngcontent-ng-c258238721="" automation-id="avatar-pi-icon"
                                        class="ets-icon-star-fill ets-icon-tiny pi-star-5 ng-star-inserted"></span>
                                    <!---->
                                </a>
                                <!---->
                            </et-avatar>
                            <div _ngcontent-ng-c2221439911="" class="user-name-container"><span
                                    _ngcontent-ng-c2221439911="" class="user-full-name"><?php echo $rvw['name']; ?></span><span
                                    _ngcontent-ng-c2221439911="" class="user-name ng-star-inserted">@<?php echo $rvw['username']; ?></span>
                                <!---->
                            </div>
                        </div>
                    </et-tabs-start-slot>
                    <!---->
                </div>
                
                <!---->
                <div _ngcontent-ng-c183670752="" class="tabs-slot-container end-slot ng-star-inserted">
                    <et-tabs-end-slot _ngcontent-ng-c2221439911="" class="tab-slot ng-star-inserted"
                        _nghost-ng-c3141274682="" style="">
                        <div _ngcontent-ng-c2221439911="" class="user-tabs-slot">
                            <div _ngcontent-ng-c2221439911="" class="et-flex ng-star-inserted">
                                <div _ngcontent-ng-c2221439911=""
                                    class="et-add-to-watchlist-button-collapsed ng-star-inserted">
                                    
                                </div>
                                <!---->
                                <et-copy-button _ngcontent-ng-c2221439911="" btnclass="ets-button-tiny"
                                    automation-id="user-page-copy-button-container" _nghost-ng-c4186398575=""
                                    class="ng-star-inserted"><button _ngcontent-ng-c4186398575=""
                                        automation-id="copy-button-execution"
                                        class="et-copy-button ets-button-basic ets-button-primary ets-button-tiny"> Copy this trader
                                    </button></et-copy-button>
                                <!---->
                            </div>
                            <!---->
                            <et-select _ngcontent-ng-c2221439911="" isnewdropdownstyle="true"
                                automation-id="my-user-actions-dropdown"
                                class="no-icon select-header-icon ng-tns-c206250979-232 ng-star-inserted"
                                _nghost-ng-c206250979="">
                                <div _ngcontent-ng-c206250979="" class="ng-tns-c206250979-232 new-dropdown-style">
                                    <et-select-header _ngcontent-ng-c2221439911=""
                                        automation-id="user-header-dots-menu-button"
                                        class="three-dots-dropdown-header ng-tns-c206250979-232"
                                        _nghost-ng-c3317408547="">
                                        <div _ngcontent-ng-c3317408547="" automation-id="select-header-text"
                                            class="header-text"><span _ngcontent-ng-c2221439911=""
                                                class="ets-icon-three-dots-fill ets-icon-small"></span></div><i
                                            _ngcontent-ng-c3317408547="" automation-id="select-header-icon-arrow-down"
                                            class="icon-arrow-down"></i><i _ngcontent-ng-c3317408547=""
                                            class="arrow-down"></i>
                                    </et-select-header>
                                    <!---->
                                </div>
                                <!---->
                                <!---->
                                <!---->
                            </et-select>
                            <!---->
                        </div>
                    </et-tabs-end-slot>
                    <!---->
                </div>
                <!---->
                <!---->
            </et-tabs>
        </div><a _ngcontent-ng-c2221439911="" class="user-tabs-swipe-anchor"></a>
        <et-user-overview _ngcontent-ng-c2221439911="" _nghost-ng-c894592211="" class="ng-star-inserted">
            <div _ngcontent-ng-c894592211="" class="et-overview-page-layout ng-star-inserted">
                               
                
                















                
                
                
                <div _ngcontent-ng-c894592211="" class="overview-page-body ng-star-inserted">
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    <et-user-stats-chart _ngcontent-ng-c894592211="" _nghost-ng-c1273128201="" class="ng-star-inserted" style="order: 0;">
                        <et-card _ngcontent-ng-c1273128201="" automation-id="user-stats-chart-card" _nghost-ng-c659745017="">
                            <section _ngcontent-ng-c659745017="">
                                <et-card-content _ngcontent-ng-c1273128201="" class="user-stats-container et-flex-column" _nghost-ng-c1576166095="">
                                    <et-card-title _ngcontent-ng-c1273128201="" _nghost-ng-c3130752205="">
                                        <h2 _ngcontent-ng-c3130752205="" class="et-h2 et-font-s">
                                            <div _ngcontent-ng-c1273128201="" class="user-stats-title-container"><span _ngcontent-ng-c1273128201="" class="user-stats-main-title et-flex-align-center ng-star-inserted">
                                                    Performance
                                                    <!---->
                                                    <!---->
                                                </span>
                                                <!---->
                                                <div _ngcontent-ng-c1273128201="" automation-id="user-page-performance-chart-return" class="last-change-info positive-return ng-star-inserted" style="visibility: hidden;"><span _ngcontent-ng-c1273128201="" class="arrow-sign"></span><span _ngcontent-ng-c1273128201="" class="head-info-stats-change ets-num-m positive-return"> 0%
                                                    </span><span _ngcontent-ng-c1273128201="" class="ets-secondary-info">Return</span>
                                                    <!---->
                                                </div>
                                                <!---->
                                            </div>
                                            <et-select _ngcontent-ng-c1273128201="" automation-id="user-page-performance-chart-dropdown" class="range-select ng-tns-c3799892002-295 ets-chip ets-select ng-star-inserted" _nghost-ng-c3799892002="">
                                               
                                                <!---->
                                                <!---->
                                            </et-select>
                                            <!---->
                                        </h2>
                                    </et-card-title>
                                    <div _ngcontent-ng-c1273128201="" automation-id="user-stats-chart-container" class="user-stats-chart-container et-flex">
                                        <div _ngcontent-ng-c1273128201="" etclickoutside="" class="candles-container et-flex">
                                            <div _ngcontent-ng-c1273128201="" automation-id="stats-chart-full-month" class="month-full-candle-container et-flex-column ng-star-inserted">
                                                <div _ngcontent-ng-c1273128201="" automation-id="stats-chart-gain-tooltip" class="gain-tooltip et-flex-center ng-star-inserted"><span _ngcontent-ng-c1273128201="" class="tooltip-number negative-tooltip">-3.68%</span>
                                                    <!----><span _ngcontent-ng-c1273128201="" class="tooltip-date ng-star-inserted"><span _ngcontent-ng-c1273128201="">2025</span></span>
                                                    <!---->
                                                </div>
                                                <!---->
                                                <!---->
                                                <div _ngcontent-ng-c1273128201="" class="empty-candle-container">
                                                    <!---->
                                                </div>
                                                <div _ngcontent-ng-c1273128201="" class="empty-candle-container negative negative-margin-top">
                                                    <div _ngcontent-ng-c1273128201="" class="negative-candle ng-star-inserted" style="height: 4.00348%;"></div>
                                                    <!---->
                                                </div>
                                                <div _ngcontent-ng-c1273128201="" automation-id="user-page-performance-chart-time-period" class="et-flex-justify-center candle-description">
                                                    <!----><span _ngcontent-ng-c1273128201="" class="ets-num-xxs candle-description__text ng-star-inserted">2025</span>
                                                    <!---->
                                                </div>
                                            </div>
                                            <div _ngcontent-ng-c1273128201="" automation-id="stats-chart-full-month" class="month-full-candle-container et-flex-column ng-star-inserted">
                                                <div _ngcontent-ng-c1273128201="" automation-id="stats-chart-gain-tooltip" class="gain-tooltip et-flex-center ng-star-inserted"><span _ngcontent-ng-c1273128201="" class="tooltip-number positive-tooltip">24.12%</span>
                                                    <!----><span _ngcontent-ng-c1273128201="" class="tooltip-date ng-star-inserted"><span _ngcontent-ng-c1273128201="">2024</span></span>
                                                    <!---->
                                                </div>
                                                <!---->
                                                <!---->
                                                <div _ngcontent-ng-c1273128201="" class="empty-candle-container">
                                                    <div _ngcontent-ng-c1273128201="" class="positive-candle ng-star-inserted" style="height: 26.2402%;"></div>
                                                    <!---->
                                                </div>
                                                <div _ngcontent-ng-c1273128201="" class="empty-candle-container negative negative-margin-top">
                                                    <!---->
                                                </div>
                                                <div _ngcontent-ng-c1273128201="" automation-id="user-page-performance-chart-time-period" class="et-flex-justify-center candle-description">
                                                    <!----><span _ngcontent-ng-c1273128201="" class="ets-num-xxs candle-description__text ng-star-inserted">2024</span>
                                                    <!---->
                                                </div>
                                            </div>
                                            <div _ngcontent-ng-c1273128201="" automation-id="stats-chart-full-month" class="month-full-candle-container et-flex-column ng-star-inserted">
                                                <div _ngcontent-ng-c1273128201="" automation-id="stats-chart-gain-tooltip" class="gain-tooltip et-flex-center ng-star-inserted"><span _ngcontent-ng-c1273128201="" class="tooltip-number positive-tooltip">50.53%</span>
                                                    <!----><span _ngcontent-ng-c1273128201="" class="tooltip-date ng-star-inserted"><span _ngcontent-ng-c1273128201="">2023</span></span>
                                                    <!---->
                                                </div>
                                                <!---->
                                                <!---->
                                                <div _ngcontent-ng-c1273128201="" class="empty-candle-container">
                                                    <div _ngcontent-ng-c1273128201="" class="positive-candle ng-star-inserted" style="height: 54.9717%;"></div>
                                                    <!---->
                                                </div>
                                                <div _ngcontent-ng-c1273128201="" class="empty-candle-container negative negative-margin-top">
                                                    <!---->
                                                </div>
                                                <div _ngcontent-ng-c1273128201="" automation-id="user-page-performance-chart-time-period" class="et-flex-justify-center candle-description">
                                                    <!----><span _ngcontent-ng-c1273128201="" class="ets-num-xxs candle-description__text ng-star-inserted">2023</span>
                                                    <!---->
                                                </div>
                                            </div>
                                            <div _ngcontent-ng-c1273128201="" automation-id="stats-chart-full-month" class="month-full-candle-container et-flex-column ng-star-inserted">
                                                <div _ngcontent-ng-c1273128201="" automation-id="stats-chart-gain-tooltip" class="gain-tooltip et-flex-center ng-star-inserted"><span _ngcontent-ng-c1273128201="" class="tooltip-number negative-tooltip">-38.49%</span>
                                                    <!----><span _ngcontent-ng-c1273128201="" class="tooltip-date ng-star-inserted"><span _ngcontent-ng-c1273128201="">2022</span></span>
                                                    <!---->
                                                </div>
                                                <!---->
                                                <!---->
                                                <div _ngcontent-ng-c1273128201="" class="empty-candle-container">
                                                    <!---->
                                                </div>
                                                <div _ngcontent-ng-c1273128201="" class="empty-candle-container negative negative-margin-top">
                                                    <div _ngcontent-ng-c1273128201="" class="negative-candle ng-star-inserted" style="height: 41.8734%;"></div>
                                                    <!---->
                                                </div>
                                                <div _ngcontent-ng-c1273128201="" automation-id="user-page-performance-chart-time-period" class="et-flex-justify-center candle-description">
                                                    <!----><span _ngcontent-ng-c1273128201="" class="ets-num-xxs candle-description__text ng-star-inserted">2022</span>
                                                    <!---->
                                                </div>
                                            </div>
                                            <div _ngcontent-ng-c1273128201="" automation-id="stats-chart-full-month" class="month-full-candle-container et-flex-column ng-star-inserted">
                                                <div _ngcontent-ng-c1273128201="" automation-id="stats-chart-gain-tooltip" class="gain-tooltip et-flex-center ng-star-inserted"><span _ngcontent-ng-c1273128201="" class="tooltip-number negative-tooltip">-7.17%</span>
                                                    <!----><span _ngcontent-ng-c1273128201="" class="tooltip-date ng-star-inserted"><span _ngcontent-ng-c1273128201="">2021</span></span>
                                                    <!---->
                                                </div>
                                                <!---->
                                                <!---->
                                                <div _ngcontent-ng-c1273128201="" class="empty-candle-container">
                                                    <!---->
                                                </div>
                                                <div _ngcontent-ng-c1273128201="" class="empty-candle-container negative negative-margin-top">
                                                    <div _ngcontent-ng-c1273128201="" class="negative-candle ng-star-inserted" style="height: 7.80026%;"></div>
                                                    <!---->
                                                </div>
                                                <div _ngcontent-ng-c1273128201="" automation-id="user-page-performance-chart-time-period" class="et-flex-justify-center candle-description">
                                                    <!----><span _ngcontent-ng-c1273128201="" class="ets-num-xxs candle-description__text ng-star-inserted">2021</span>
                                                    <!---->
                                                </div>
                                            </div>
                                            <div _ngcontent-ng-c1273128201="" automation-id="stats-chart-full-month" class="month-full-candle-container et-flex-column ng-star-inserted">
                                                <div _ngcontent-ng-c1273128201="" automation-id="stats-chart-gain-tooltip" class="gain-tooltip et-flex-center ng-star-inserted"><span _ngcontent-ng-c1273128201="" class="tooltip-number positive-tooltip">80.65%</span>
                                                    <!----><span _ngcontent-ng-c1273128201="" class="tooltip-date ng-star-inserted"><span _ngcontent-ng-c1273128201="">2020</span></span>
                                                    <!---->
                                                </div>
                                                <!---->
                                                <!---->
                                                <div _ngcontent-ng-c1273128201="" class="empty-candle-container">
                                                    <div _ngcontent-ng-c1273128201="" class="positive-candle ng-star-inserted" style="height: 87.7393%;"></div>
                                                    <!---->
                                                </div>
                                                <div _ngcontent-ng-c1273128201="" class="empty-candle-container negative negative-margin-top">
                                                    <!---->
                                                </div>
                                                <div _ngcontent-ng-c1273128201="" automation-id="user-page-performance-chart-time-period" class="et-flex-justify-center candle-description">
                                                    <!----><span _ngcontent-ng-c1273128201="" class="ets-num-xxs candle-description__text ng-star-inserted">2020</span>
                                                    <!---->
                                                </div>
                                            </div>
                                            <div _ngcontent-ng-c1273128201="" automation-id="stats-chart-full-month" class="month-full-candle-container et-flex-column ng-star-inserted">
                                                <div _ngcontent-ng-c1273128201="" automation-id="stats-chart-gain-tooltip" class="gain-tooltip et-flex-center ng-star-inserted"><span _ngcontent-ng-c1273128201="" class="tooltip-number positive-tooltip">22.14%</span>
                                                    <!----><span _ngcontent-ng-c1273128201="" class="tooltip-date ng-star-inserted"><span _ngcontent-ng-c1273128201="">2019</span></span>
                                                    <!---->
                                                </div>
                                                <!---->
                                                <!---->
                                                <div _ngcontent-ng-c1273128201="" class="empty-candle-container">
                                                    <div _ngcontent-ng-c1273128201="" class="positive-candle ng-star-inserted" style="height: 24.0862%;"></div>
                                                    <!---->
                                                </div>
                                                <div _ngcontent-ng-c1273128201="" class="empty-candle-container negative negative-margin-top">
                                                    <!---->
                                                </div>
                                                <div _ngcontent-ng-c1273128201="" automation-id="user-page-performance-chart-time-period" class="et-flex-justify-center candle-description">
                                                    <!----><span _ngcontent-ng-c1273128201="" class="ets-num-xxs candle-description__text ng-star-inserted">2019</span>
                                                    <!---->
                                                </div>
                                            </div>
                                            <div _ngcontent-ng-c1273128201="" automation-id="stats-chart-full-month" class="month-full-candle-container et-flex-column ng-star-inserted">
                                                <div _ngcontent-ng-c1273128201="" automation-id="stats-chart-gain-tooltip" class="gain-tooltip et-flex-center ng-star-inserted"><span _ngcontent-ng-c1273128201="" class="tooltip-number positive-tooltip">0%</span>
                                                    <!----><span _ngcontent-ng-c1273128201="" class="tooltip-date ng-star-inserted"><span _ngcontent-ng-c1273128201="">2018</span></span>
                                                    <!---->
                                                </div>
                                                <!---->
                                                <!---->
                                                <div _ngcontent-ng-c1273128201="" class="empty-candle-container">
                                                    <!---->
                                                </div>
                                                <div _ngcontent-ng-c1273128201="" class="empty-candle-container negative negative-margin-top">
                                                    <!---->
                                                </div>
                                                <div _ngcontent-ng-c1273128201="" automation-id="user-page-performance-chart-time-period" class="et-flex-justify-center candle-description">
                                                    <!----><span _ngcontent-ng-c1273128201="" class="ets-num-xxs candle-description__text ng-star-inserted">2018</span>
                                                    <!---->
                                                </div>
                                            </div>
                                            <div _ngcontent-ng-c1273128201="" automation-id="stats-chart-full-month" class="month-full-candle-container et-flex-column ng-star-inserted">
                                                <div _ngcontent-ng-c1273128201="" automation-id="stats-chart-gain-tooltip" class="gain-tooltip et-flex-center ng-star-inserted"><span _ngcontent-ng-c1273128201="" class="tooltip-number negative-tooltip">-91.92%</span>
                                                    <!----><span _ngcontent-ng-c1273128201="" class="tooltip-date ng-star-inserted"><span _ngcontent-ng-c1273128201="">2017</span></span>
                                                    <!---->
                                                </div>
                                                <!---->
                                                <!---->
                                                <div _ngcontent-ng-c1273128201="" class="empty-candle-container">
                                                    <!---->
                                                </div>
                                                <div _ngcontent-ng-c1273128201="" class="empty-candle-container negative negative-margin-top">
                                                    <div _ngcontent-ng-c1273128201="" class="negative-candle ng-star-inserted" style="height: 100%;">
                                                    </div>
                                                    <!---->
                                                </div>
                                                <div _ngcontent-ng-c1273128201="" automation-id="user-page-performance-chart-time-period" class="et-flex-justify-center candle-description">
                                                    <!----><span _ngcontent-ng-c1273128201="" class="ets-num-xxs candle-description__text ng-star-inserted">2017</span>
                                                    <!---->
                                                </div>
                                            </div>
                                            <!---->
                                            <!---->
                                            <!---->
                                        </div>
                                        <div _ngcontent-ng-c1273128201="" class="size-numbers-container et-flex-column et-flex-between-align-center">
                                            <span _ngcontent-ng-c1273128201="">91.9%</span><span _ngcontent-ng-c1273128201="">0%</span><span _ngcontent-ng-c1273128201="">-91.9%</span>
                                        </div>
                                    </div>
                                    <div _ngcontent-ng-c1273128201="" automation-id="user-info-container" class="user-info-container et-flex">
                                        <div _ngcontent-ng-c1273128201="" class="data-column start-column et-flex-column">
                                            <div _ngcontent-ng-c1273128201="" automation-id="stats-chart-return-ytd-parameter" class="data-row et-flex-between-align-center first-row"><span _ngcontent-ng-c1273128201="" class="data-title ets-plain-text">
                                                    Return YTD <span _ngcontent-ng-c1273128201="" automation-id="stats-chart-parameter-info-icon" class="ets-icon-info ets-icon-tiny"></span>
                                                    <!---->
                                                </span><span _ngcontent-ng-c1273128201="" automation-id="return-ytd-data-value-parameter" class="data-value ets-num-s ets-negative"> -3.13% </span></div>
                                            <div _ngcontent-ng-c1273128201="" automation-id="stats-chart-return-2y-parameter" class="data-row et-flex-between-align-center"><span _ngcontent-ng-c1273128201="" class="data-title data-title-return-2y ets-plain-text"> Return 2Y
                                                    <span _ngcontent-ng-c1273128201="" automation-id="stats-chart-parameter-info-icon" class="ets-icon-info ets-icon-tiny"></span>
                                                    <!---->
                                                </span><span _ngcontent-ng-c1273128201="" automation-id="return-2y-data-value-parameter" class="data-value ets-num-s ets-positive"> 80.98% </span></div>
                                        </div>
                                        <div _ngcontent-ng-c1273128201="" class="et-vertical-divider ng-star-inserted">
                                        </div>
                                        <!---->
                                        <div _ngcontent-ng-c1273128201="" class="data-column ng-star-inserted">
                                            <div _ngcontent-ng-c1273128201="" automation-id="stats-chart-risk-parameter" class="data-row et-flex-between-align-center first-row"><span _ngcontent-ng-c1273128201="" class="data-title ets-plain-text"> Avg.
                                                    Risk Score (last 7D) <span _ngcontent-ng-c1273128201="" etrisktooltip="" automation-id="stats-chart-parameter-info-icon" class="ets-icon-info ets-icon-tiny" style="position: relative;">
                                                        <et-risk-tooltip-template _nghost-ng-c742348448="" class="ng-star-inserted"><span _ngcontent-ng-c742348448="" class="et-risk-score-tooltip"></span>
                                                            <!---->
                                                            <!---->
                                                        </et-risk-tooltip-template>
                                                    </span>
                                                    <!---->
                                                </span>
                                                <div _ngcontent-ng-c1273128201="" class="risk-default risk-level6 risk-s"> 6 </div>
                                            </div>
                                            <div _ngcontent-ng-c1273128201="" automation-id="stats-chart-profitable-weeks-parameter" class="data-row et-flex-between-align-center end-row ng-star-inserted">
                                                <span _ngcontent-ng-c1273128201="" class="data-title ets-plain-text">
                                                    Profitable Weeks <span _ngcontent-ng-c1273128201="" automation-id="stats-chart-parameter-info-icon" class="ets-icon-info ets-icon-tiny"></span>
                                                    <!---->
                                                </span><span _ngcontent-ng-c1273128201="" class="data-value ets-num-s">
                                                    51.85% </span>
                                            </div>
                                            <!---->
                                        </div>
                                        <!---->
                                    </div>
                                </et-card-content>
                            </section>
                            <!---->
                        </et-card>
                        <!---->
                        <!---->
                        <!---->
                        <!---->
                        <!---->
                        <!---->
                    </et-user-stats-chart>
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    <!---->
                    <et-my-copy-widget _ngcontent-ng-c894592211="" _nghost-ng-c2664824871="" class="ng-star-inserted"
                        style="order: 2;">
                        <!---->
                    </et-my-copy-widget>
                    <!---->
                 
                    <!---->
                    <div _ngcontent-ng-c894592211="" class="sticky-sidebar-container" style="order: 4; top: 75px;">
                        <et-users-instruments-widget _ngcontent-ng-c894592211=""
                            automation-id="user-overview-top-traded" elementname="Top Traded" _nghost-ng-c2559084783=""
                            class="ng-star-inserted">
                            <et-card _ngcontent-ng-c2559084783="" _nghost-ng-c659745017="">
                                <section _ngcontent-ng-c659745017="">
                                    <et-card-title _ngcontent-ng-c2559084783="" automation-id="widget-list-title"
                                        etinviewport="" _nghost-ng-c3130752205="">
                                        <h2 _ngcontent-ng-c3130752205="" class="et-h2 et-font-s"> Closed/Open Trades </h2>
                                    </et-card-title>
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  <et-user-performance-trades-frequently-new _ngcontent-ng-c3441088007="" _nghost-ng-c1307947889=""><et-card _ngcontent-ng-c1307947889="" class="performance-trades-frequently ets-main-bg ng-star-inserted" _nghost-ng-c659745017="">
                                    <section _ngcontent-ng-c659745017=""><et-card-title _ngcontent-ng-c1307947889="" automation-id="user-stats-performance-trades-frequently-title" class="trades-frequently" _nghost-ng-c3130752205="">
                                            <h2 _ngcontent-ng-c3130752205="" class="et-h2 et-font-s"> Your Trades on this Channel
                                           </h2>
                                        </et-card-title>
                                        
                                        
                                        
                                  
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                                                     
                                     <?php
$stmt = $db->prepare("
    SELECT t.*, c.name AS trader_name
    FROM tradelogcl t
    LEFT JOIN copy_traders c ON t.channel_id = c.channel_id
    WHERE t.user_id = ? AND t.channel_id='$trx'
    ORDER BY t.id DESC
    LIMIT 1000
");
$stmt->bind_param("i", $userDetail['id']);
$stmt->execute();
$tradeResult = $stmt->get_result();

if ($tradeResult->num_rows > 0) {
    while ($tradeRow = $tradeResult->fetch_assoc()) {
        $randomUp = substr(str_shuffle('0123456789787833'), 0, 1);
        $randomDown = substr(str_shuffle('123456789787833'), 0, 2);

        $status = $tradeRow['trade_status'];
        $statusSymbol = $status === 'Won' ? '+' : ($status === 'Lost' ? '-' : '');
        $statusColor = $status === 'Won' ? 'green' : ($status === 'Lost' ? 'red' : '');
        $statusText = $status === 'Won' ? 'Profitable' : ($status === 'Lost' ? 'Non-Profitable' : 'On Going');

        $min = $tradeRow['minRange'];
        $max = $tradeRow['maxRange'];
        $initialValue = $max - $min;
        $liveId = 'liveValue_' . $tradeRow['id'];
?>
   <et-card-content _ngcontent-ng-c1307947889="" class="top-trade-row ng-star-inserted" _nghost-ng-c1576166095="">
         <div _ngcontent-ng-c1307947889="" class="mid-trade-row">
                                                
                                                
    <a 
           class="top-trade-colum avatar-and-name" automation-id="user-stats-performance-trades-frequently-item" _ngcontent-ng-c1307947889="">
            <div class="performance-avatar-wrapper" automation-id="cd-user-stats-performance-trades-frequently-icon"  style="background-color: rgb(45, 140, 255);" _ngcontent-ng-c1307947889=""></div>
          
          
            <div class="user-info" _ngcontent-ng-c1307947889="">
                <span class="symbol-full ets-bold" automation-id="user-stats-performance-item-short-name" _ngcontent-ng-c1307947889="">CT-<?= htmlspecialchars($tradeRow['trade_trx']) ?></span>
                <div class="user-trade-info" _ngcontent-ng-c1307947889="">
                    <span _ngcontent-ng-c1307947889="" class="ets-num-xs ets-thin ets-neutral-120">
                    <b _ngcontent-ng-c1307947889="">
                        <?= $statusSymbol ?>
                        $<?php
                            if ($status !== 'On Going') {
                                echo number_format($tradeRow['amount'], 2);
                            }
                        ?>
                    </b></span>
                    <span class="ets-num-xs" _ngcontent-ng-c1307947889="">(<?= htmlspecialchars($tradeRow['options']) ?>)</span>
                </div>
               
            </div>
        </a>

        <div class="top-trade-colum rtl-responsive" _ngcontent-ng-c1307947889="" automation-id="user-stats-performance-trades-frequently-average-trades">
            <div class="top-trade-stat ets-flex rtl-responsive" _ngcontent-ng-c1307947889="">
                <span class="positive ets-num-xs ets-flex rtl-responsive" _ngcontent-ng-c1307947889="">
                    <span class="arrow-up" _ngcontent-ng-c1307947889=""></span><?= $randomUp ?>%
                </span>
                <span class="ets-secondary-info ets-neutral-90" _ngcontent-ng-c1307947889="">Avg. Profit</span>
            </div>
            <div class="top-trade-stat ets-flex rtl-responsive" _ngcontent-ng-c1307947889="">
                <span class="negative ets-num-xs ets-flex rtl-responsive" _ngcontent-ng-c1307947889="">
                    <span class="arrow-down" _ngcontent-ng-c1307947889=""></span>-<?= $randomDown ?>%
                </span>
                <span class="ets-secondary-info ets-neutral-90" _ngcontent-ng-c1307947889="">Avg. Loss</span>
            </div>
        </div>

        <div class="top-profit" _ngcontent-ng-Xc1307947889="">
            <div class="top-trade-profit" _ngcontent-ng-c1307947889="">
                <span class="ets-num-m" style="color: <?= $statusColor ?>;" _ngcontent-ng-c1307947889="">
                    <?= $statusSymbol ?> $
                    <?php if ($status === 'On Going'): ?>
                        <span id="<?= $liveId ?>" style="font-weight:bold;" _ngcontent-ng-c1307947889=""><?= number_format($initialValue, 2) ?></span>
                        <script _ngcontent-ng-c1307947889="">
                            let value = <?= $initialValue ?>;
                            const min = <?= $min ?>;
                            const max = <?= $max ?>;
                            const el = document.getElementById("<?= $liveId ?>");
                            setInterval(() => {
                                value += (Math.random() * 5 - 2.5);
                                if (value < min - 10) value = min;
                                if (value > max + 10) value = max;
                                el.style.color = value < min ? 'red' : 'green';
                                el.innerText = value.toFixed(2);
                            }, 200);
                        </script>
                    <?php else: ?>
                        <?= number_format($tradeRow['amount'], 2) ?>
                    <?php endif; ?>
                </span>
                <span class="ets-secondary-info ets-neutral-90" _ngcontent-ng-c1307947889=""><?= $statusText ?></span>
                <br _ngcontent-ng-c1307947889="">
                <span _ngcontent-ng-c1307947889=""><?= date("F j, Y", strtotime($tradeRow['date'])) ?></span>
            </div>
        </div>
    </div>
</et-card-content>

<?php
    } // End while
} else {
?>        
                                        


<div class="overview__wrap" ngcontent-ng-c1307947889="">
    <div class="overview__table" ngcontent-ng-c1307947889="">
        <div class="row" style="margin: 100px auto;" ngcontent-ng-c1307947889="">
            <div class="col-md-12 text-center" ngcontent-ng-c1307947889="">
                <p class="mt-2" ngcontent-ng-c1307947889="">No data to show</p>
            </div>
        </div>
    </div>
</div>

<?php } ?>
                                 
                                        
                                        
                                        
                                        
                                     <!----></section>
                                </et-card><!----></et-user-performance-trades-frequently-new>
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                    <table class="table table-hover table-nowrap dataTable no-footer" id="DataTables_Table_0" aria-describedby="DataTables_Table_0_info">
                  <thead>
                    <tr>
                    <th scope="col" class="sorting sorting_asc" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-sort="ascending" aria-label="Name: activate to sort column descending" style="width: 202.216px;">
                    TRN</th><th class="w-md-20 sorting" scope="col" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-label="Trading Account: activate to sort column ascending" style="width: 119.227px;">
                    Status
                    </th><th class="w-md-20 sorting" scope="col" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-label="Status: activate to sort column ascending" style="width: 120.375px;">
                    Channel Name</th><th class="w-md-20 sorting" scope="col" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-label="Amount Invested: activate to sort column ascending" style="width: 119.125px;">
                    Amount Invested</th>
                    <th class="w-md-20 sorting" scope="col" tabindex="0" aria-controls="DataTables_Table_0" rowspan="1" colspan="1" aria-label="Date: activate to sort column ascending" style="width: 113.568px;">Date</th>
                    </tr>
                  </thead>
                  <tbody>
                            

                          <?php
										$retopen=mysqli_query($db,"select * from copy_trading_log where copy_trading_log.user_id='".$userDetail['id']."' AND copy_trading_log.channel='$trx' ORDER BY id DESC 
										LIMIT 100");
										$numopen=mysqli_num_rows($retopen);
											if($numopen>0)
											{
										while ($rowopen=mysqli_fetch_array($retopen)) {

										?>




                      <tr class="odd">
                        <td class="sorting_1">
                          <div class="d-flex align-items-center gap-3">
                            <div class="icon icon-shape rounded-circle icon-sm flex-none w-rem-10 h-rem-10 text-sm bg-primary bg-opacity-25 text-primary"><i class="bi bi-send-fill"></i></div>
                            <div class="">
                              <a class="d-inline-block text-sm text-heading fw-semibold" href="#"> 
                              </a>
                              <span class="d-block text-xs text-muted">
                                  
                              </span>
                              <span class="d-block text-xs text-muted"><?php echo $rowopen['trx']; ?></span>
                            </div>
                          </div>
                        </td>
                        <td class="">

                         <span class="text-success fw-semibold"><?php echo  $rowopen['status'];  ?></span>
                          
                        </td>
                        <td class=""><?php echo $rowopen['channel_name']; ?> </td>
                        <td class="">$<?php echo  number_format($rowopen['invested_amount'], 2);  ?></td>
                                                 
                                               
                        <td class=""><?php echo date("F j, Y ", strtotime($rowopen['created_at'])); ?></td>

                    </tr>
                                              
                                              
                       

              <?php } } else{ ?>
										
                <div class="overview__wrap">
                <div class="overview__table">
                    <div class="row" style="margin: 100px auto;">
                      <div class="col-md-12 text-center">
                         <p class="mt-2"> No data to show </p>
                      </div>
                    </div>
                   </div>
              </div>
                          
                              
                
               <?php } ?>  
                                </section>
                            </et-card>
                            <!---->
                            <!---->
                            <!---->
                            <!---->
                            <!---->
                            <!----> 
                            
                            <br>
                        <hr>
                        </et-users-instruments-widget>
                        <!---->
                        
                        
                      
                        
                        <et-users-instruments-widget _ngcontent-ng-c894592211=""
                            automation-id="user-overview-similar-traders" elementname="Similar Traders"
                            _nghost-ng-c2559084783="" class="ng-star-inserted">
                            <et-card _ngcontent-ng-c2559084783="" _nghost-ng-c659745017="">
                                <section _ngcontent-ng-c659745017="">
                                    <et-card-title _ngcontent-ng-c2559084783="" automation-id="widget-list-title"
                                        etinviewport="" _nghost-ng-c3130752205="">
                                        <h2 _ngcontent-ng-c3130752205="" class="et-h2 et-font-s"> Trading Log </h2>
                                    </et-card-title>
                                    
                                    
                                    <table class="table table-hover table-nowrap dataTable no-footer" id="DataTables_Table_0" aria-describedby="DataTables_Table_0_info">
               
                  <tbody>
                            

                          <?php
										$retopen=mysqli_query($db,"select * from tradelogcl where tradelogcl.user_id='".$userDetail['id']."' AND tradelogcl.channel_id='$trx' ORDER BY id DESC 
										LIMIT 100");
										$numopen=mysqli_num_rows($retopen);
											if($numopen>0)
											{
										while ($rowopen=mysqli_fetch_array($retopen)) {

										?>



                   
                       

              <?php } } else{ ?>
										
                <div class="overview__wrap">
                <div class="overview__table">
                    <div class="row" style="margin: 100px auto;">
                      <div class="col-md-12 text-center">
                         <p class="mt-2"> No data to show </p>
                      </div>
                    </div>
                   </div>
              </div>
                          
                              
                
               <?php } ?>   
                        
                        </div>
                          </div>
          </table>
          
          <br>
          <hr>
                                </section>
                            </et-card>
                            <!---->
                            <!---->
                            <!---->
                            <!---->
                            <!---->
                            <!---->
                        </et-users-instruments-widget>
                        <!---->
                        <!---->
                        <et-marketing-banner _ngcontent-ng-c894592211="" bannerid="userPage" class="feed-banner"
                            _nghost-ng-c864126033="">
                            <!---->
                        </et-marketing-banner>
                        <et-disclosure _ngcontent-ng-c894592211="" disclosuretranslationkey="usDisclosure.text"
                            tooltiptranslationkey="usDisclosure.tooltipText">
                            <!---->
                            <!---->
                        </et-disclosure>
                    </div>
                </div>































                <div  _ngcontent-ng-c894592211="" class="overview-page-sidebar ng-star-inserted" >
                  
                  <!---->
                  <et-user-exposure _ngcontent-ng-c894592211="" _nghost-ng-c4022194820="" style="order: 1;">
                      <!---->
                  </et-user-exposure>
                  <div _ngcontent-ng-c894592211="" class="overview-feed-container ng-star-inserted" style="order: 3;">
                      <div _ngcontent-ng-c894592211="" class="updates-alert-placeholder ng-star-inserted"></div>
                      <!---->
                      <!---->
                      <div _ngcontent-ng-c894592211="" class="bottom-feed-container">
                          
                          <!---->
                          <et-pinned-posts _ngcontent-ng-c894592211="" _nghost-ng-c3637692239=""
                              class="ng-tns-c3637692239-292 ng-star-inserted">
                              <!---->
                              <!---->
                          </et-pinned-posts>
                          <et-select _ngcontent-ng-c894592211="" isnewdropdownstyle="true"
                              automation-id="feed-user-options-dropdown"
                              class="feed-selector ng-tns-c206250979-293 ng-star-inserted" _nghost-ng-c206250979="">
                              <div _ngcontent-ng-c206250979="" class="ng-tns-c206250979-293 new-dropdown-style">
                                  <et-select-header _ngcontent-ng-c894592211=""
                                      automation-id="user-feed-dropdown-header"
                                      class="select-feed-header et-bolder ng-tns-c206250979-293"
                                      _nghost-ng-c3317408547="">
                                      <div _ngcontent-ng-c3317408547="" automation-id="select-header-text"
                                          class="header-text"><span _ngcontent-ng-c894592211=""
                                              class="et-font-l et-bolder">Top news</span></div><i
                                          _ngcontent-ng-c3317408547="" automation-id="select-header-icon-arrow-down"
                                          class="icon-arrow-down"></i><i _ngcontent-ng-c3317408547=""
                                          class="arrow-down"></i>
                                  </et-select-header>
                                  <!---->
                              </div>
                              <!---->
                              <!---->
                              <!---->
                          </et-select>
                          <!---->
                          
                          
                          
                          
                          
                          
                          
                          
                          
                          
                             <et-user-page-bio _ngcontent-ng-c894592211="" _nghost-ng-c2276076805=""
                        class="ng-tns-c2276076805-294 ng-star-inserted" style="order: 3;">
                        <et-card _ngcontent-ng-c2276076805="" _nghost-ng-c659745017=""
                            class="ng-tns-c2276076805-294 ng-star-inserted">
                            <section _ngcontent-ng-c659745017="">
                                <et-card-title _ngcontent-ng-c2276076805="" _nghost-ng-c3130752205="">
                                    <h2 _ngcontent-ng-c3130752205="" class="et-h2 et-font-s">
                                        <div _ngcontent-ng-c2276076805=""
                                            class="card-title-wrapper ng-tns-c2276076805-294 ng-star-inserted">
                                            <div _ngcontent-ng-c2276076805=""
                                                class="et-flex-between-align-center ng-tns-c2276076805-294">
                                                <div _ngcontent-ng-c2276076805="" class="ng-tns-c2276076805-294">About
                                                    <?php echo $rvw['username']; ?></div>
                                                <!---->
                                            </div>
                                            <div _ngcontent-ng-c2276076805=""
                                                class="user-page-bio-chips-wrapper et-flex-align-center ng-tns-c2276076805-294">
                                                <et-user-page-bio-chips _ngcontent-ng-c2276076805=""
                                                    _nghost-ng-c3749167355=""
                                                    class="ng-tns-c2276076805-294 ng-star-inserted">
                                                    <div _ngcontent-ng-c3749167355=""
                                                        class="strategies-chips-container ets-info ng-star-inserted">
                                                        <div _ngcontent-ng-c3749167355=""
                                                            class="country-and-strategy-wrapper"><a
                                                                _ngcontent-ng-c3749167355=""
                                                                automation-id="user-bio-country"
                                                                class="ets-label ets-neutral-label ng-star-inserted"
                                                               
                                                               ><span
                                                                    _ngcontent-ng-c3749167355=""
                                                                    class="ets-label-text ets-semi-bold"> <?php echo $rvw['leverage']; ?>. Leverage
                                                                </span></a>
                                                            <!----><span _ngcontent-ng-c3749167355=""
                                                                class="label-dot-separator ng-star-inserted"></span>
                                                            <!---->
                                                            <div _ngcontent-ng-c3749167355=""
                                                                automation-id="user-bio-strategy-label"
                                                                class="ets-label ets-neutral-label ng-star-inserted">
                                                                <span _ngcontent-ng-c3749167355=""
                                                                    class="ets-label-text ets-semi-bold">minimum Copy:
                                                                </span><span _ngcontent-ng-c3749167355=""
                                                                    class="ets-label-text ets-semi-bold"> $<?php echo  number_format($rvw['min_amount'], 2);  ?></span>
                                                            </div>
                                                            <!---->
                                                            <!---->
                                                        </div>
<br><hr><br>
                                                       <b> Contact Information:</b> <?php echo $rvw['bio']; ?>
                                                        <!---->
                                                    </div>
                                                    <!---->
                                                </et-user-page-bio-chips>
                                                <!---->
                                            </div>
                                        </div>
                                        <!---->
                                    </h2>
                                </et-card-title>
                                <et-card-content _ngcontent-ng-c2276076805="" _nghost-ng-c1576166095="">
                                    <!---->
                                    <!---->
                                    <!---->
                                    <div _ngcontent-ng-c2276076805=""
                                        class="short-bio-container ng-tns-c2276076805-294 ng-star-inserted">
                                        <div _ngcontent-ng-c2276076805="" automation-id="user-bio-short-bio-text"
                                            class="about-me-text ets-info ng-tns-c2276076805-294"> <?php echo $rvw['description']; ?></div>
                                        <!---->
                                        <!---->
                                        <!---->
                                    </div>
                                    <!---->
                                    <!---->
                                    <!---->
                                    <!---->
                                    <!---->
                                    <!---->
                                    <!---->
                                    <div _ngcontent-ng-c2276076805=""
                                        class="stats-container et-horizontal-divider et-margin-top-l ng-tns-c2276076805-294 ng-star-inserted">
                                        <div _ngcontent-ng-c2276076805=""
                                            class="user-social-stat et-flex-column et-flex-align-center ng-tns-c2276076805-294 ng-star-inserted">
                                            <span _ngcontent-ng-c2276076805="" automation-id="user-bio-copiers-number"
                                                class="et-font-xxl ets-bold ng-tns-c2276076805-294"> <?php echo $rvw['investors']; ?> </span><span
                                                _ngcontent-ng-c2276076805=""
                                                class="ets-secondary-info ng-tns-c2276076805-294">Copiers</span>
                                        </div>
                                        <div _ngcontent-ng-c2276076805=""
                                            class="et-vertical-divider ng-tns-c2276076805-294 ng-star-inserted"></div>
                                        <div _ngcontent-ng-c2276076805=""
                                            class="user-social-stat et-flex-column et-flex-align-center ng-tns-c2276076805-294 ng-star-inserted">
                                            <span _ngcontent-ng-c2276076805="" automation-id="user-bio-followers-number"
                                                class="et-font-xxl ets-bold ng-tns-c2276076805-294"> <?php echo $rvw['fees']; ?>% </span><span
                                                _ngcontent-ng-c2276076805=""
                                                class="ets-secondary-info ng-tns-c2276076805-294">Fee</span>
                                        </div>
                                        <!---->
                                        <!---->
                                        <!---->
                                    </div>
                                    <!---->
                                    <!---->
                                </et-card-content>
                            </section>
                        </et-card>
                        <!---->
                        <!---->
                        <!---->
                        <!---->
                        <!---->
                    </et-user-page-bio>
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                          <et-feed _ngcontent-ng-c894592211="" etinviewport="" class="user-page-feed ng-star-inserted"
                              _nghost-ng-c2632139819="">
                              <div _ngcontent-ng-c2632139819="" automation-id="feed-wrapp" etfeedkeyboardscroll=""
                                  class="main-feed-wrapper">
                                  <div _ngcontent-ng-c2632139819="" class="ng-star-inserted">
                                      <div _ngcontent-ng-c2632139819="">
                                       
                                          
                                          
                                          
                                            <!-- TradingView Widget BEGIN -->
                                      <div class="tradingview-widget-container">
                                          <div class="tradingview-widget-container__widget"></div>
                                          <div class="tradingview-widget-copyright"><a href="https://www.tradingview.com/" rel="noopener nofollow" target="_blank"><span class="blue-text">Track all markets on TradingView</span></a></div>
                                          <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-timeline.js" async>
                                              {
                                                  "feedMode": "all_symbols",
                                                  "isTransparent": false,
                                                  "displayMode": "adaptive",
                                                  "width": "100%",
                                                  "height": "550",
                                                  "colorTheme": "light",
                                                  "locale": "en"
                                              }
                                          </script>
                                      </div>
                                      <!-- TradingView Widget END -->


                                          <!---->
                                          <!---->
                                          <!---->
                                          <!---->
                                          <!---->
                                      </div>
                                  </div>
                                  <!---->
                                  <!---->
                              </div>
                              <!---->
                              <!---->
                          </et-feed>
                          <!---->
                      </div>
                  </div>
                  <!---->
                </div>


                <!---->
                <!---->
                <!---->
            </div>
            <!---->
            <!---->
        </et-user-overview>
        <!---->
        <!---->
        <!---->
        <!---->
        <!---->
        <!---->
        <!---->
        <!---->
        <!---->
        <!---->
        <!---->
    </div>
    <!---->
    <!---->
    <!---->
    <!---->
    <!---->
    <!---->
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
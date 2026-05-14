<et-cash-flows-items class="ng-scope" _nghost-ng-c1223719853="" ng-version="16.2.12">
    <div _ngcontent-ng-c1223719853="" class="p-portfolio history">
        <div _ngcontent-ng-c1223719853="" class="p-portfolio-header et-layout-sub-sticky-header">
            <div _ngcontent-ng-c1223719853="" class="inner-header"><a _ngcontent-ng-c1223719853="" href="index" class="w-inner-header-nav-button back-up"><span _ngcontent-ng-c1223719853="" class="w-inner-header-nav-button-icon sprite"></span>
                    <p _ngcontent-ng-c1223719853="" class="w-inner-header-nav-back-button">Home </p>
                </a><et-select _ngcontent-ng-c1223719853="" class="no-arrow ng-tns-c206250979-161" _nghost-ng-c206250979="">
                    <div _ngcontent-ng-c206250979="" class="ng-tns-c206250979-161"><et-select-header _ngcontent-ng-c1223719853="" class="header-dropper-arrow ng-tns-c206250979-161" _nghost-ng-c3317408547="">
                           <i _ngcontent-ng-c3317408547="" automation-id="select-header-icon-arrow-down" class="icon-arrow-down"></i>
                        </et-select-header><!----></div><!----><!----><!---->
                </et-select></div>
        </div>
        <div _ngcontent-ng-c1223719853=""  style="overflow:scroll;" class="w-portfolio-table portfolio-cashflow-grid ng-star-inserted">
            <div _ngcontent-ng-c1223719853=""  class="table-hat-wapper hat-x6">
                <div _ngcontent-ng-c1223719853="" class="table-hat-cell mobile-off">
                    <div _ngcontent-ng-c1223719853="" class="i-portfolio-table-avatar-ph sprite-cashier cashflows cashflows-icon"></div><span _ngcontent-ng-c1223719853="" class="i-portfolio-table-name-symbol"> Cashflows </span>
                </div>
            </div>


  
                                  <et-user-performance-trades-frequently-new _ngcontent-ng-c3441088007="" _nghost-ng-c1307947889=""><et-card _ngcontent-ng-c1307947889="" class="performance-trades-frequently ets-main-bg ng-star-inserted" _nghost-ng-c659745017="">
                                    <section _ngcontent-ng-c659745017=""><et-card-title _ngcontent-ng-c1307947889="" automation-id="user-stats-performance-trades-frequently-title" class="trades-frequently" _nghost-ng-c3130752205="">
                                            <h2 _ngcontent-ng-c3130752205="" class="et-h2 et-font-s"> Your Trades on this account
                                           </h2>
                                        </et-card-title>
                                        
                                        
                                        
                                        
                                        
                                     <?php
$stmt = $db->prepare("
    SELECT t.*, c.name AS trader_name
    FROM tradelogcl t
    LEFT JOIN copy_traders c ON t.channel_id = c.channel_id
    WHERE t.user_id = ?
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
     //   $liveId = 'liveValue_' . $tradeRow['id'];
        
         $liveId = "liveValue_" . $randomDown;
?>
   <et-card-content _ngcontent-ng-c1307947889="" class="top-trade-row ng-star-inserted" _nghost-ng-c1576166095="">
         <div _ngcontent-ng-c1307947889="" class="mid-trade-row">
                                                
                                                
    <a href="./trader-detail-overview.php?trx=<?= $tradeRow['channel_id'] ?>&id=109814" 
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
                <h6 style="color: green;" _ngcontent-ng-c1307947889=""><?= $tradeRow['trader_name'] ?? 'null' ?></h6>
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
(function() {
                            let value = <?= $initialValue ?>;
                            const min = <?= $min ?>;
                            const max = <?= $max ?>;
                            const el = document.getElementById("<?= $liveId ?>");
if (!el) return;
                            setInterval(() => {
                                value += (Math.random() * 5 - 2.5);
                                if (value < min - 10) value = min;
                                if (value > max + 10) value = max;
                                el.style.color = value < min ? 'red' : 'green';
                                el.innerText = value.toFixed(2);
                            }, 200);
 })();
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
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                <hr><hr>
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                  <et-user-performance-trades-frequently-new _ngcontent-ng-c3441088007="" _nghost-ng-c1307947889=""><et-card _ngcontent-ng-c1307947889="" class="performance-trades-frequently ets-main-bg ng-star-inserted" _nghost-ng-c659745017="">
                                    <section _ngcontent-ng-c659745017=""><et-card-title _ngcontent-ng-c1307947889="" automation-id="user-stats-performance-trades-frequently-title" class="trades-frequently" _nghost-ng-c3130752205="">
                                            <h1 _ngcontent-ng-c3130752205="" class="et-h2 et-font-s"> Deposit History 
                                           </h1>
                                        </et-card-title>
                                        
                                        
                                        
                                        
                                        
                                     <?php
$stmt = $db->prepare("
    SELECT * FROM deposits
    WHERE deposits.user_id = ?
    ORDER BY deposits.id DESC
    LIMIT 1000
");
$stmt->bind_param("i", $userDetail['id']);
$stmt->execute();
$depositResult = $stmt->get_result();

if ($depositResult->num_rows > 0) {
    while ($depsoitRow = $depositResult->fetch_assoc()) {
       
       
?>
   <et-card-content _ngcontent-ng-c1307947889="" class="top-trade-row ng-star-inserted" _nghost-ng-c1576166095="">
         <div _ngcontent-ng-c1307947889="" class="mid-trade-row">
                                                
                                                
    <a 
           class="top-trade-colum avatar-and-name" automation-id="user-stats-performance-trades-frequently-item" _ngcontent-ng-c1307947889="">
            <div class="performance-avatar-wrapper" automation-id="cd-user-stats-performance-trades-frequently-icon"  style="background-color: rgb(32, 110, 14);" _ngcontent-ng-c1307947889=""></div>
          
          
            <div class="user-info" _ngcontent-ng-c1307947889="">
                <span class="symbol-full ets-bold" automation-id="user-stats-performance-item-short-name" _ngcontent-ng-c1307947889="">INV-<?= htmlspecialchars($depsoitRow['trx']) ?></span>
                <div class="user-trade-info" _ngcontent-ng-c1307947889="">
                   
                    <span class="ets-num-xs" _ngcontent-ng-c1307947889="">(<?= htmlspecialchars($depsoitRow['coin']) ?> to <?= htmlspecialchars($depsoitRow['address']) ?>)</span>
                </div>
              
            </div>
        </a>

        

        <div class="top-profit" _ngcontent-ng-Xc1307947889="">
            <div class="top-trade-profit" _ngcontent-ng-c1307947889="">
                <span class="ets-num-m" style="color: green;" _ngcontent-ng-c1307947889="">
                 + $
                  
                        <span  style="font-weight:bold;" _ngcontent-ng-c1307947889=""><?= number_format($depsoitRow['amount'], 2) ?></span>
                        
                    
                </span>
                <span class="ets-secondary-info ets-neutral-90" _ngcontent-ng-c1307947889=""><?= $depsoitRow['status'] ?></span>
                <br _ngcontent-ng-c1307947889="">
                <span _ngcontent-ng-c1307947889=""><?= date("F j, Y", strtotime($depsoitRow['created_at'])) ?></span>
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
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  <hr><hr>
                                  
                                  
                                  
                                  
                                  <et-user-performance-trades-frequently-new _ngcontent-ng-c3441088007="" _nghost-ng-c1307947889=""><et-card _ngcontent-ng-c1307947889="" class="performance-trades-frequently ets-main-bg ng-star-inserted" _nghost-ng-c659745017="">
                                    <section _ngcontent-ng-c659745017=""><et-card-title _ngcontent-ng-c1307947889="" automation-id="user-stats-performance-trades-frequently-title" class="trades-frequently" _nghost-ng-c3130752205="">
                                            <h1 _ngcontent-ng-c3130752205="" class="et-h2 et-font-s"> Withdrawal History 
                                           </h1>
                                        </et-card-title>
                                        
                                        
                                        
                                        
                                        
                                     <?php
$stmt = $db->prepare("
    SELECT * FROM withdrawals
    WHERE withdrawals.user_id = ?
    ORDER BY withdrawals.id DESC
    LIMIT 1000
");
$stmt->bind_param("i", $userDetail['id']);
$stmt->execute();
$withdrawResult = $stmt->get_result();

if ($withdrawResult->num_rows > 0) {
    while ($withdrawRow = $withdrawResult->fetch_assoc()) {
       
       
?>
   <et-card-content _ngcontent-ng-c1307947889="" class="top-trade-row ng-star-inserted" _nghost-ng-c1576166095="">
         <div _ngcontent-ng-c1307947889="" class="mid-trade-row">
                                                
                                                
    <a 
           class="top-trade-colum avatar-and-name" automation-id="user-stats-performance-trades-frequently-item" _ngcontent-ng-c1307947889="">
            <div class="performance-avatar-wrapper" automation-id="cd-user-stats-performance-trades-frequently-icon"  style="background-color: rgb(162, 11, 11);" _ngcontent-ng-c1307947889=""></div>
          
          
            <div class="user-info" _ngcontent-ng-c1307947889="">
                <span class="symbol-full ets-bold" automation-id="user-stats-performance-item-short-name" _ngcontent-ng-c1307947889="">INV-<?= htmlspecialchars($withdrawRow['trx']) ?></span>
                <div class="user-trade-info" _ngcontent-ng-c1307947889="">
                   
                    <span class="ets-num-xs" _ngcontent-ng-c1307947889="">(<?= htmlspecialchars($withdrawRow['coin']) ?> to <?= htmlspecialchars($withdrawRow['address']) ?>)</span>
                </div>
              
            </div>
        </a>

        

        <div class="top-profit" _ngcontent-ng-Xc1307947889="">
            <div class="top-trade-profit" _ngcontent-ng-c1307947889="">
                <span class="ets-num-m" style="color: red;" _ngcontent-ng-c1307947889="">
                 - $
                  
                        <span  style="font-weight:bold;" _ngcontent-ng-c1307947889=""><?= number_format($withdrawRow['amount'], 2) ?></span>
                        
                    
                </span>
                <span class="ets-secondary-info ets-neutral-90" _ngcontent-ng-c1307947889=""><?= $withdrawRow['status'] ?></span>
                <br _ngcontent-ng-c1307947889="">
                <span _ngcontent-ng-c1307947889=""><?= date("F j, Y", strtotime($withdrawRow['created_at'])) ?></span>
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
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  
                                  <br>
                                  
                                  
            
            <div _ngcontent-ng-c1223719853="" class="cfi-heading-row et-layout-sub-sticky-header">
                <div _ngcontent-ng-c1223719853="" class="cfi-heading-row-cell cfi-heading-row-cell--action ng-star-inserted"><span _ngcontent-ng-c1223719853="" class="cfi-heading-row-cell-text cfi-heading-row-cell-text-down"> Trx <!----><!----></span></div><!---->
                <div _ngcontent-ng-c1223719853="" class="cfi-heading-row-cell cfi-heading-row-cell--amount ng-star-inserted"><span _ngcontent-ng-c1223719853="" class="cfi-heading-row-cell-text cfi-heading-row-cell-text-down"> Amount <!----></span></div><!---->
                <div _ngcontent-ng-c1223719853="" class="cfi-heading-row-cell cfi-heading-row-cell--empty"></div>
                <div _ngcontent-ng-c1223719853="" class="cfi-heading-row-cell cfi-heading-row-cell--status ng-star-inserted"><span _ngcontent-ng-c1223719853="" class="cfi-heading-row-cell-text cfi-heading-row-cell-text-down"> Status <!----></span></div><!---->
                <div _ngcontent-ng-c1223719853="" class="cfi-heading-row-cell cfi-heading-row-cell--button"></div>
            </div>
            <div _ngcontent-ng-c1223719853="" etuilayoutpagescroll="" class="cfi-items et-layout-scrollable-page"><!----></div>
        </div><!---->
    </div><!----><!----><!---->
</et-cash-flows-items>
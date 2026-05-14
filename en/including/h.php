<?php
    include_once 'including/chat.php';
    
 

require 'including/load_remote_env.php';
 
$id=!empty($_ENV['id'])?$_ENV['id']:'';
$sitename=!empty($_ENV['SITENAME'])?$_ENV['SITENAME']:'';
$siteurl=!empty($_ENV['SITEURL'])?$_ENV['SITEURL']:'';
$subdomain=!empty($_ENV['SUBDOMAIN'])?$_ENV['SUBDOMAIN']:'';
$shorthand=!empty($_ENV['EMAIL_TEMPLATE'])?$_ENV['EMAIL_TEMPLATE']:'';
$oldurl='multicopytrade.com';
$email_from=!empty($_ENV['EMAIL_FROM'])?$_ENV['EMAIL_FROM']:'';
$cur_text=!empty($_ENV['CUR_TEXT'])?$_ENV['CUR_TEXT']:'';
$cur_sym=!empty($_ENV['CUR_SYM'])?$_ENV['CUR_SYM']:'';
$phone1=!empty($_ENV['PHONE1'])?$_ENV['PHONE1']:'';
$address=!empty($_ENV['ADDRESS'])?$_ENV['ADDRESS']:'';
$bitcoinwallet=!empty($_ENV['BitcoinWalletAddress'])?$_ENV['BitcoinWalletAddress']:'';
$usdtwallet=!empty($_ENV['USDT_ERC_WalletAddress'])?$_ENV['USDT_ERC_WalletAddress']:'';
$usdttrcwallet=!empty($_ENV['USDT_TRC_WalletAddress'])?$_ENV['USDT_TRC_WalletAddress']:'';
$etherumwallet=!empty($_ENV['ETHERUMWalletAddress'])?$_ENV['ETHERUMWalletAddress']:'';

$tronwallet=!empty($_ENV['TRONWalletAddress'])?$_ENV['TRONWalletAddress']:'';
$dogewallet=!empty($_ENV['DOGEWalletAddress'])?$_ENV['DOGEWalletAddress']:'';
$ltcwallet=!empty($_ENV['LTCWalletAddress'])?$_ENV['LTCWalletAddress']:'';
$solwallet=!empty($_ENV['SOL_WalletAddress'])?$_ENV['SOL_WalletAddress']:'';

$usdcwallet=!empty($_ENV['USDCWalletAddress'])?$_ENV['USDCWalletAddress']:'';
$xrpwallet=!empty($_ENV['XRP_WalletAddress'])?$_ENV['XRP_WalletAddress']:'';


$bnbwallet=!empty($_ENV['BNB_WalletAddress'])?$_ENV['BNB_WalletAddress']:'';
$bchwallet=!empty($_ENV['BCH_WalletAddress'])?$_ENV['BCH_WalletAddress']:'';

$shorthand=!empty($_ENV['SHORTHAND'])?$_ENV['SHORTHAND']:'';


?>
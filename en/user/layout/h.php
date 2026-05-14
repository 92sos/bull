<meta name="robots" content="index,follow">
  <meta name="robots" content="noindex,follow">
  <meta name="robots" content="index,nofollow">
  <meta name="robots" content="noindex,nofollow">
  <meta name="googlebot" content="noindex,nofollow,noarchive,nosnippet,noodp">
  <meta name="robots" content="noindex,nofollow,noarchive,nosnippet,noodp">



<?php

include_once '../including/chat.php';

   include_once 'layout/server.php';

 $sql1="SELECT * FROM general_settings ORDER BY id DESC LIMIT 0,1";
  $res1= $db->query($sql1);
  $data=$res1->fetch_assoc();
  $id=!empty($data['id'])?$data['id']:'';
 
  $headermail=!empty($data['headermail'])?$data['headermail']:'';
  $footermail=!empty($data['footermail'])?$data['footermail']:'';







require '../including/load_remote_env.php';
 
$id=!empty($_ENV['id'])?$_ENV['id']:'';
$sitename=!empty($_ENV['SITENAME'])?$_ENV['SITENAME']:'';
$siteurl=!empty($_ENV['SITEURL'])?$_ENV['SITEURL']:'';
$siteurl2=!empty($_ENV['SITEURL2'])?$_ENV['SITEURL2']:'';
$subdomain=!empty($_ENV['SUBDOMAIN'])?$_ENV['SUBDOMAIN']:'';
$EMAIL_TEMPLATE=!empty($_ENV['EMAIL_TEMPLATE'])?$_ENV['EMAIL_TEMPLATE']:'';
$email_from=!empty($_ENV['EMAIL_FROM'])?$_ENV['EMAIL_FROM']:'';
$cur_text=!empty($_ENV['CUR_TEXT'])?$_ENV['CUR_TEXT']:'';
$cur_sym=!empty($_ENV['CUR_SYM'])?$_ENV['CUR_SYM']:'';
$bitcoinwallet=!empty($_ENV['BitcoinWalletAddress'])?$_ENV['BitcoinWalletAddress']:'';
$usdtwallet=!empty($_ENV['USDT_ERC_WalletAddress'])?$_ENV['USDT_ERC_WalletAddress']:'';
$usdttrcwallet=!empty($_ENV['USDT_TRC_WalletAddress'])?$_ENV['USDT_TRC_WalletAddress']:'';
$etherumwallet=!empty($_ENV['ETHERUMWalletAddress'])?$_ENV['ETHERUMWalletAddress']:'';

$tronwallet=!empty($_ENV['TRONWalletAddress'])?$_ENV['TRONWalletAddress']:'';
$dogewallet=!empty($_ENV['DOGEWalletAddress'])?$_ENV['DOGEWalletAddress']:'';
$ltcwallet=!empty($_ENV['LTCWalletAddress'])?$_ENV['LTCWalletAddress']:'';
$solwallet=!empty($_ENV['SOLANA'])?$_ENV['SOLANA']:'';
$shorthand=!empty($_ENV['SHORTHAND'])?$_ENV['SHORTHAND']:'';
$xrpwallet=!empty($_ENV['XRP'])?$_ENV['XRP']:'';

?>
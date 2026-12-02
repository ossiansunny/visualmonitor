<?php
require_once "mysqlkanshi.php";
require_once "hostping.php";
error_reporting(E_ALL);
///----------------Unix/Windows---------------
function getagent($host,$community) {
  $pingsw=hostping($host);
  if ($pingsw==0){
    /// sysLocation.0にok サイト内全てok ng サイト内にpingエラーあり 
    $resstr = snmp2_get($host, $community, ".1.3.6.1.2.1.1.6.0",1000000,1);  
    if($resstr){
      $str=explode(':',$resstr);
      $strval=trim($str[1]);    
      return $strval;
    }else{
      writelogd('snmpagent.php','snmpget failed '.$host.' '.$community);
      return '';  /// return empty
    }
  }else{
    return '';
  }
}

function putagent($host,$community,$value) {
  $pingsw=hostping($host);
  if ($pingsw==0){
    if($value=='ok'){
      $resstr = snmp2_set($host, $community, ".1.3.6.1.2.1.1.6.0" , "s", "ok",1000000,1);
    }else if($value=='ng'){
      $resstr = snmp2_set($host, $community, ".1.3.6.1.2.1.1.6.0" , "s", "ng",1000000,1);
    }else{
      $resstr = snmp2_set($host, $community, ".1.3.6.1.2.1.1.6.0" , "s", "sb",1000000,1);
    }
    if($resstr){
      return true;
    }else{
      return false;
    }
  }else{
    return false;
  }
}

?>


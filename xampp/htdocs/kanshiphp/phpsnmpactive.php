<?php
error_reporting(0);
ini_set('display_errors', 0);
//E_ALL & ~E_WARNING);
/// SNMP sysLocation.0 をチェック
function snmpactive($host,$community) {
  if(substr(PHP_OS,0,6)=="Darwin"){
    $output=array();
    $result=array();
    $cmd="snmpget -v2c -c{$community} {$host} .1.3.6.1.2.1.1.6.0";
    exec($cmd,$output,$result);
    return $result;
  }else{
    $snmparray = array();
    $snmparray = snmp2_get($host, $community, ".1.3.6.1.2.1.1.6.0",1000000,1);
    if (! $snmparray){
      return 1;
    }else{
      return 0;
    }
  }
}
///
//$rtn=snmpactive('192.168.1.155','public');
//var_dump($rtn);
?>


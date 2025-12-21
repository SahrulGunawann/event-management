<?php


namespace Google\Service\AndroidManagement;

class NetworkInfo extends \Google\Collection
{
  protected $collection_key = 'telephonyInfos';
  
  public $imei;
  
  public $meid;
  
  public $networkOperatorName;
  protected $telephonyInfosType = TelephonyInfo::class;
  protected $telephonyInfosDataType = 'array';
  
  public $wifiMacAddress;

  
  public function setImei($imei)
  {
    $this->imei = $imei;
  }
  
  public function getImei()
  {
    return $this->imei;
  }
  
  public function setMeid($meid)
  {
    $this->meid = $meid;
  }
  
  public function getMeid()
  {
    return $this->meid;
  }
  
  public function setNetworkOperatorName($networkOperatorName)
  {
    $this->networkOperatorName = $networkOperatorName;
  }
  
  public function getNetworkOperatorName()
  {
    return $this->networkOperatorName;
  }
  
  public function setTelephonyInfos($telephonyInfos)
  {
    $this->telephonyInfos = $telephonyInfos;
  }
  
  public function getTelephonyInfos()
  {
    return $this->telephonyInfos;
  }
  
  public function setWifiMacAddress($wifiMacAddress)
  {
    $this->wifiMacAddress = $wifiMacAddress;
  }
  
  public function getWifiMacAddress()
  {
    return $this->wifiMacAddress;
  }
}


class_alias(NetworkInfo::class, 'Google_Service_AndroidManagement_NetworkInfo');

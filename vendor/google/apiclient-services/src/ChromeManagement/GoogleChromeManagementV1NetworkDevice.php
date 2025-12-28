<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1NetworkDevice extends \Google\Model
{
  
  public const TYPE_NETWORK_DEVICE_TYPE_UNSPECIFIED = 'NETWORK_DEVICE_TYPE_UNSPECIFIED';
  
  public const TYPE_CELLULAR_DEVICE = 'CELLULAR_DEVICE';
  
  public const TYPE_ETHERNET_DEVICE = 'ETHERNET_DEVICE';
  
  public const TYPE_WIFI_DEVICE = 'WIFI_DEVICE';
  
  public $iccid;
  
  public $imei;
  
  public $macAddress;
  
  public $mdn;
  
  public $meid;
  
  public $type;

  
  public function setIccid($iccid)
  {
    $this->iccid = $iccid;
  }
  
  public function getIccid()
  {
    return $this->iccid;
  }
  
  public function setImei($imei)
  {
    $this->imei = $imei;
  }
  
  public function getImei()
  {
    return $this->imei;
  }
  
  public function setMacAddress($macAddress)
  {
    $this->macAddress = $macAddress;
  }
  
  public function getMacAddress()
  {
    return $this->macAddress;
  }
  
  public function setMdn($mdn)
  {
    $this->mdn = $mdn;
  }
  
  public function getMdn()
  {
    return $this->mdn;
  }
  
  public function setMeid($meid)
  {
    $this->meid = $meid;
  }
  
  public function getMeid()
  {
    return $this->meid;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleChromeManagementV1NetworkDevice::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1NetworkDevice');

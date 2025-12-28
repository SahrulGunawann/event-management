<?php


namespace Google\Service\AndroidManagement;

class WifiRoamingSetting extends \Google\Model
{
  
  public const WIFI_ROAMING_MODE_WIFI_ROAMING_MODE_UNSPECIFIED = 'WIFI_ROAMING_MODE_UNSPECIFIED';
  
  public const WIFI_ROAMING_MODE_WIFI_ROAMING_DISABLED = 'WIFI_ROAMING_DISABLED';
  
  public const WIFI_ROAMING_MODE_WIFI_ROAMING_DEFAULT = 'WIFI_ROAMING_DEFAULT';
  
  public const WIFI_ROAMING_MODE_WIFI_ROAMING_AGGRESSIVE = 'WIFI_ROAMING_AGGRESSIVE';
  
  public $wifiRoamingMode;
  
  public $wifiSsid;

  
  public function setWifiRoamingMode($wifiRoamingMode)
  {
    $this->wifiRoamingMode = $wifiRoamingMode;
  }
  
  public function getWifiRoamingMode()
  {
    return $this->wifiRoamingMode;
  }
  
  public function setWifiSsid($wifiSsid)
  {
    $this->wifiSsid = $wifiSsid;
  }
  
  public function getWifiSsid()
  {
    return $this->wifiSsid;
  }
}


class_alias(WifiRoamingSetting::class, 'Google_Service_AndroidManagement_WifiRoamingSetting');

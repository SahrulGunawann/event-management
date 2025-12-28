<?php


namespace Google\Service\AndroidManagement;

class WifiSsid extends \Google\Model
{
  
  public $wifiSsid;

  
  public function setWifiSsid($wifiSsid)
  {
    $this->wifiSsid = $wifiSsid;
  }
  
  public function getWifiSsid()
  {
    return $this->wifiSsid;
  }
}


class_alias(WifiSsid::class, 'Google_Service_AndroidManagement_WifiSsid');

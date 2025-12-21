<?php


namespace Google\Service\AndroidManagement;

class OncWifiContext extends \Google\Model
{
  
  public $wifiGuid;

  
  public function setWifiGuid($wifiGuid)
  {
    $this->wifiGuid = $wifiGuid;
  }
  
  public function getWifiGuid()
  {
    return $this->wifiGuid;
  }
}


class_alias(OncWifiContext::class, 'Google_Service_AndroidManagement_OncWifiContext');

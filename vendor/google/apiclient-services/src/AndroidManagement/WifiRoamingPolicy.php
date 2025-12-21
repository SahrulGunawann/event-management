<?php


namespace Google\Service\AndroidManagement;

class WifiRoamingPolicy extends \Google\Collection
{
  protected $collection_key = 'wifiRoamingSettings';
  protected $wifiRoamingSettingsType = WifiRoamingSetting::class;
  protected $wifiRoamingSettingsDataType = 'array';

  
  public function setWifiRoamingSettings($wifiRoamingSettings)
  {
    $this->wifiRoamingSettings = $wifiRoamingSettings;
  }
  
  public function getWifiRoamingSettings()
  {
    return $this->wifiRoamingSettings;
  }
}


class_alias(WifiRoamingPolicy::class, 'Google_Service_AndroidManagement_WifiRoamingPolicy');

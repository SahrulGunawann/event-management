<?php


namespace Google\Service\AndroidManagement;

class DeviceRadioState extends \Google\Model
{
  
  public const AIRPLANE_MODE_STATE_AIRPLANE_MODE_STATE_UNSPECIFIED = 'AIRPLANE_MODE_STATE_UNSPECIFIED';
  
  public const AIRPLANE_MODE_STATE_AIRPLANE_MODE_USER_CHOICE = 'AIRPLANE_MODE_USER_CHOICE';
  
  public const AIRPLANE_MODE_STATE_AIRPLANE_MODE_DISABLED = 'AIRPLANE_MODE_DISABLED';
  
  public const CELLULAR_TWO_GS_TATE_CELLULAR_TWO_G_STATE_UNSPECIFIED = 'CELLULAR_TWO_G_STATE_UNSPECIFIED';
  
  public const CELLULAR_TWO_GS_TATE_CELLULAR_TWO_G_USER_CHOICE = 'CELLULAR_TWO_G_USER_CHOICE';
  
  public const CELLULAR_TWO_GS_TATE_CELLULAR_TWO_G_DISABLED = 'CELLULAR_TWO_G_DISABLED';
  
  public const MINIMUM_WIFI_SECURITY_LEVEL_MINIMUM_WIFI_SECURITY_LEVEL_UNSPECIFIED = 'MINIMUM_WIFI_SECURITY_LEVEL_UNSPECIFIED';
  
  public const MINIMUM_WIFI_SECURITY_LEVEL_OPEN_NETWORK_SECURITY = 'OPEN_NETWORK_SECURITY';
  
  public const MINIMUM_WIFI_SECURITY_LEVEL_PERSONAL_NETWORK_SECURITY = 'PERSONAL_NETWORK_SECURITY';
  
  public const MINIMUM_WIFI_SECURITY_LEVEL_ENTERPRISE_NETWORK_SECURITY = 'ENTERPRISE_NETWORK_SECURITY';
  
  public const MINIMUM_WIFI_SECURITY_LEVEL_ENTERPRISE_BIT192_NETWORK_SECURITY = 'ENTERPRISE_BIT192_NETWORK_SECURITY';
  
  public const ULTRA_WIDEBAND_STATE_ULTRA_WIDEBAND_STATE_UNSPECIFIED = 'ULTRA_WIDEBAND_STATE_UNSPECIFIED';
  
  public const ULTRA_WIDEBAND_STATE_ULTRA_WIDEBAND_USER_CHOICE = 'ULTRA_WIDEBAND_USER_CHOICE';
  
  public const ULTRA_WIDEBAND_STATE_ULTRA_WIDEBAND_DISABLED = 'ULTRA_WIDEBAND_DISABLED';
  
  public const WIFI_STATE_WIFI_STATE_UNSPECIFIED = 'WIFI_STATE_UNSPECIFIED';
  
  public const WIFI_STATE_WIFI_STATE_USER_CHOICE = 'WIFI_STATE_USER_CHOICE';
  
  public const WIFI_STATE_WIFI_ENABLED = 'WIFI_ENABLED';
  
  public const WIFI_STATE_WIFI_DISABLED = 'WIFI_DISABLED';
  
  public $airplaneModeState;
  
  public $cellularTwoGState;
  
  public $minimumWifiSecurityLevel;
  
  public $ultraWidebandState;
  
  public $wifiState;

  
  public function setAirplaneModeState($airplaneModeState)
  {
    $this->airplaneModeState = $airplaneModeState;
  }
  
  public function getAirplaneModeState()
  {
    return $this->airplaneModeState;
  }
  
  public function setCellularTwoGState($cellularTwoGState)
  {
    $this->cellularTwoGState = $cellularTwoGState;
  }
  
  public function getCellularTwoGState()
  {
    return $this->cellularTwoGState;
  }
  
  public function setMinimumWifiSecurityLevel($minimumWifiSecurityLevel)
  {
    $this->minimumWifiSecurityLevel = $minimumWifiSecurityLevel;
  }
  
  public function getMinimumWifiSecurityLevel()
  {
    return $this->minimumWifiSecurityLevel;
  }
  
  public function setUltraWidebandState($ultraWidebandState)
  {
    $this->ultraWidebandState = $ultraWidebandState;
  }
  
  public function getUltraWidebandState()
  {
    return $this->ultraWidebandState;
  }
  
  public function setWifiState($wifiState)
  {
    $this->wifiState = $wifiState;
  }
  
  public function getWifiState()
  {
    return $this->wifiState;
  }
}


class_alias(DeviceRadioState::class, 'Google_Service_AndroidManagement_DeviceRadioState');

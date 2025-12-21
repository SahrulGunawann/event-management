<?php


namespace Google\Service\AndroidManagement;

class WifiSsidPolicy extends \Google\Collection
{
  
  public const WIFI_SSID_POLICY_TYPE_WIFI_SSID_POLICY_TYPE_UNSPECIFIED = 'WIFI_SSID_POLICY_TYPE_UNSPECIFIED';
  
  public const WIFI_SSID_POLICY_TYPE_WIFI_SSID_DENYLIST = 'WIFI_SSID_DENYLIST';
  
  public const WIFI_SSID_POLICY_TYPE_WIFI_SSID_ALLOWLIST = 'WIFI_SSID_ALLOWLIST';
  protected $collection_key = 'wifiSsids';
  
  public $wifiSsidPolicyType;
  protected $wifiSsidsType = WifiSsid::class;
  protected $wifiSsidsDataType = 'array';

  
  public function setWifiSsidPolicyType($wifiSsidPolicyType)
  {
    $this->wifiSsidPolicyType = $wifiSsidPolicyType;
  }
  
  public function getWifiSsidPolicyType()
  {
    return $this->wifiSsidPolicyType;
  }
  
  public function setWifiSsids($wifiSsids)
  {
    $this->wifiSsids = $wifiSsids;
  }
  
  public function getWifiSsids()
  {
    return $this->wifiSsids;
  }
}


class_alias(WifiSsidPolicy::class, 'Google_Service_AndroidManagement_WifiSsidPolicy');

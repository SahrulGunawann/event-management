<?php


namespace Google\Service\AndroidManagement;

class DeviceConnectivityManagement extends \Google\Model
{
  
  public const BLUETOOTH_SHARING_BLUETOOTH_SHARING_UNSPECIFIED = 'BLUETOOTH_SHARING_UNSPECIFIED';
  
  public const BLUETOOTH_SHARING_BLUETOOTH_SHARING_ALLOWED = 'BLUETOOTH_SHARING_ALLOWED';
  
  public const BLUETOOTH_SHARING_BLUETOOTH_SHARING_DISALLOWED = 'BLUETOOTH_SHARING_DISALLOWED';
  
  public const CONFIGURE_WIFI_CONFIGURE_WIFI_UNSPECIFIED = 'CONFIGURE_WIFI_UNSPECIFIED';
  
  public const CONFIGURE_WIFI_ALLOW_CONFIGURING_WIFI = 'ALLOW_CONFIGURING_WIFI';
  
  public const CONFIGURE_WIFI_DISALLOW_ADD_WIFI_CONFIG = 'DISALLOW_ADD_WIFI_CONFIG';
  
  public const CONFIGURE_WIFI_DISALLOW_CONFIGURING_WIFI = 'DISALLOW_CONFIGURING_WIFI';
  
  public const TETHERING_SETTINGS_TETHERING_SETTINGS_UNSPECIFIED = 'TETHERING_SETTINGS_UNSPECIFIED';
  
  public const TETHERING_SETTINGS_ALLOW_ALL_TETHERING = 'ALLOW_ALL_TETHERING';
  
  public const TETHERING_SETTINGS_DISALLOW_WIFI_TETHERING = 'DISALLOW_WIFI_TETHERING';
  
  public const TETHERING_SETTINGS_DISALLOW_ALL_TETHERING = 'DISALLOW_ALL_TETHERING';
  
  public const USB_DATA_ACCESS_USB_DATA_ACCESS_UNSPECIFIED = 'USB_DATA_ACCESS_UNSPECIFIED';
  
  public const USB_DATA_ACCESS_ALLOW_USB_DATA_TRANSFER = 'ALLOW_USB_DATA_TRANSFER';
  
  public const USB_DATA_ACCESS_DISALLOW_USB_FILE_TRANSFER = 'DISALLOW_USB_FILE_TRANSFER';
  
  public const USB_DATA_ACCESS_DISALLOW_USB_DATA_TRANSFER = 'DISALLOW_USB_DATA_TRANSFER';
  
  public const WIFI_DIRECT_SETTINGS_WIFI_DIRECT_SETTINGS_UNSPECIFIED = 'WIFI_DIRECT_SETTINGS_UNSPECIFIED';
  
  public const WIFI_DIRECT_SETTINGS_ALLOW_WIFI_DIRECT = 'ALLOW_WIFI_DIRECT';
  
  public const WIFI_DIRECT_SETTINGS_DISALLOW_WIFI_DIRECT = 'DISALLOW_WIFI_DIRECT';
  protected $apnPolicyType = ApnPolicy::class;
  protected $apnPolicyDataType = '';
  
  public $bluetoothSharing;
  
  public $configureWifi;
  protected $preferentialNetworkServiceSettingsType = PreferentialNetworkServiceSettings::class;
  protected $preferentialNetworkServiceSettingsDataType = '';
  
  public $tetheringSettings;
  
  public $usbDataAccess;
  
  public $wifiDirectSettings;
  protected $wifiRoamingPolicyType = WifiRoamingPolicy::class;
  protected $wifiRoamingPolicyDataType = '';
  protected $wifiSsidPolicyType = WifiSsidPolicy::class;
  protected $wifiSsidPolicyDataType = '';

  
  public function setApnPolicy(ApnPolicy $apnPolicy)
  {
    $this->apnPolicy = $apnPolicy;
  }
  
  public function getApnPolicy()
  {
    return $this->apnPolicy;
  }
  
  public function setBluetoothSharing($bluetoothSharing)
  {
    $this->bluetoothSharing = $bluetoothSharing;
  }
  
  public function getBluetoothSharing()
  {
    return $this->bluetoothSharing;
  }
  
  public function setConfigureWifi($configureWifi)
  {
    $this->configureWifi = $configureWifi;
  }
  
  public function getConfigureWifi()
  {
    return $this->configureWifi;
  }
  
  public function setPreferentialNetworkServiceSettings(PreferentialNetworkServiceSettings $preferentialNetworkServiceSettings)
  {
    $this->preferentialNetworkServiceSettings = $preferentialNetworkServiceSettings;
  }
  
  public function getPreferentialNetworkServiceSettings()
  {
    return $this->preferentialNetworkServiceSettings;
  }
  
  public function setTetheringSettings($tetheringSettings)
  {
    $this->tetheringSettings = $tetheringSettings;
  }
  
  public function getTetheringSettings()
  {
    return $this->tetheringSettings;
  }
  
  public function setUsbDataAccess($usbDataAccess)
  {
    $this->usbDataAccess = $usbDataAccess;
  }
  
  public function getUsbDataAccess()
  {
    return $this->usbDataAccess;
  }
  
  public function setWifiDirectSettings($wifiDirectSettings)
  {
    $this->wifiDirectSettings = $wifiDirectSettings;
  }
  
  public function getWifiDirectSettings()
  {
    return $this->wifiDirectSettings;
  }
  
  public function setWifiRoamingPolicy(WifiRoamingPolicy $wifiRoamingPolicy)
  {
    $this->wifiRoamingPolicy = $wifiRoamingPolicy;
  }
  
  public function getWifiRoamingPolicy()
  {
    return $this->wifiRoamingPolicy;
  }
  
  public function setWifiSsidPolicy(WifiSsidPolicy $wifiSsidPolicy)
  {
    $this->wifiSsidPolicy = $wifiSsidPolicy;
  }
  
  public function getWifiSsidPolicy()
  {
    return $this->wifiSsidPolicy;
  }
}


class_alias(DeviceConnectivityManagement::class, 'Google_Service_AndroidManagement_DeviceConnectivityManagement');

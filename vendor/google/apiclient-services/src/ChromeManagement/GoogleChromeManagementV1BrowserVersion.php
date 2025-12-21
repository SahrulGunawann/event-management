<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1BrowserVersion extends \Google\Model
{
  
  public const CHANNEL_RELEASE_CHANNEL_UNSPECIFIED = 'RELEASE_CHANNEL_UNSPECIFIED';
  
  public const CHANNEL_CANARY = 'CANARY';
  
  public const CHANNEL_DEV = 'DEV';
  
  public const CHANNEL_BETA = 'BETA';
  
  public const CHANNEL_STABLE = 'STABLE';
  
  public const SYSTEM_DEVICE_SYSTEM_UNSPECIFIED = 'DEVICE_SYSTEM_UNSPECIFIED';
  
  public const SYSTEM_SYSTEM_OTHER = 'SYSTEM_OTHER';
  
  public const SYSTEM_SYSTEM_ANDROID = 'SYSTEM_ANDROID';
  
  public const SYSTEM_SYSTEM_IOS = 'SYSTEM_IOS';
  
  public const SYSTEM_SYSTEM_CROS = 'SYSTEM_CROS';
  
  public const SYSTEM_SYSTEM_WINDOWS = 'SYSTEM_WINDOWS';
  
  public const SYSTEM_SYSTEM_MAC = 'SYSTEM_MAC';
  
  public const SYSTEM_SYSTEM_LINUX = 'SYSTEM_LINUX';
  
  public $channel;
  
  public $count;
  
  public $deviceOsVersion;
  
  public $system;
  
  public $version;

  
  public function setChannel($channel)
  {
    $this->channel = $channel;
  }
  
  public function getChannel()
  {
    return $this->channel;
  }
  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setDeviceOsVersion($deviceOsVersion)
  {
    $this->deviceOsVersion = $deviceOsVersion;
  }
  
  public function getDeviceOsVersion()
  {
    return $this->deviceOsVersion;
  }
  
  public function setSystem($system)
  {
    $this->system = $system;
  }
  
  public function getSystem()
  {
    return $this->system;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(GoogleChromeManagementV1BrowserVersion::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1BrowserVersion');

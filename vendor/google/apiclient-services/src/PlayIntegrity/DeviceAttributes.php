<?php


namespace Google\Service\PlayIntegrity;

class DeviceAttributes extends \Google\Model
{
  
  public $sdkVersion;

  
  public function setSdkVersion($sdkVersion)
  {
    $this->sdkVersion = $sdkVersion;
  }
  
  public function getSdkVersion()
  {
    return $this->sdkVersion;
  }
}


class_alias(DeviceAttributes::class, 'Google_Service_PlayIntegrity_DeviceAttributes');

<?php


namespace Google\Service\AndroidPublisher;

class ModuleTargeting extends \Google\Collection
{
  protected $collection_key = 'deviceFeatureTargeting';
  protected $deviceFeatureTargetingType = DeviceFeatureTargeting::class;
  protected $deviceFeatureTargetingDataType = 'array';
  protected $sdkVersionTargetingType = SdkVersionTargeting::class;
  protected $sdkVersionTargetingDataType = '';
  protected $userCountriesTargetingType = UserCountriesTargeting::class;
  protected $userCountriesTargetingDataType = '';

  
  public function setDeviceFeatureTargeting($deviceFeatureTargeting)
  {
    $this->deviceFeatureTargeting = $deviceFeatureTargeting;
  }
  
  public function getDeviceFeatureTargeting()
  {
    return $this->deviceFeatureTargeting;
  }
  
  public function setSdkVersionTargeting(SdkVersionTargeting $sdkVersionTargeting)
  {
    $this->sdkVersionTargeting = $sdkVersionTargeting;
  }
  
  public function getSdkVersionTargeting()
  {
    return $this->sdkVersionTargeting;
  }
  
  public function setUserCountriesTargeting(UserCountriesTargeting $userCountriesTargeting)
  {
    $this->userCountriesTargeting = $userCountriesTargeting;
  }
  
  public function getUserCountriesTargeting()
  {
    return $this->userCountriesTargeting;
  }
}


class_alias(ModuleTargeting::class, 'Google_Service_AndroidPublisher_ModuleTargeting');

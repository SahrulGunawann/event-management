<?php


namespace Google\Service\AndroidPublisher;

class DeviceFeature extends \Google\Model
{
  
  public $featureName;
  
  public $featureVersion;

  
  public function setFeatureName($featureName)
  {
    $this->featureName = $featureName;
  }
  
  public function getFeatureName()
  {
    return $this->featureName;
  }
  
  public function setFeatureVersion($featureVersion)
  {
    $this->featureVersion = $featureVersion;
  }
  
  public function getFeatureVersion()
  {
    return $this->featureVersion;
  }
}


class_alias(DeviceFeature::class, 'Google_Service_AndroidPublisher_DeviceFeature');

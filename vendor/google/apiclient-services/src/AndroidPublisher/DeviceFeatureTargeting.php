<?php


namespace Google\Service\AndroidPublisher;

class DeviceFeatureTargeting extends \Google\Model
{
  protected $requiredFeatureType = DeviceFeature::class;
  protected $requiredFeatureDataType = '';

  
  public function setRequiredFeature(DeviceFeature $requiredFeature)
  {
    $this->requiredFeature = $requiredFeature;
  }
  
  public function getRequiredFeature()
  {
    return $this->requiredFeature;
  }
}


class_alias(DeviceFeatureTargeting::class, 'Google_Service_AndroidPublisher_DeviceFeatureTargeting');

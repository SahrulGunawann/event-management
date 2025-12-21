<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1Location extends \Google\Collection
{
  protected $collection_key = 'capabilities';
  protected $capabilitiesType = GoogleCloudMlV1Capability::class;
  protected $capabilitiesDataType = 'array';
  
  public $name;

  
  public function setCapabilities($capabilities)
  {
    $this->capabilities = $capabilities;
  }
  
  public function getCapabilities()
  {
    return $this->capabilities;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudMlV1Location::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1Location');

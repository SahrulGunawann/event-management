<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteCardCapabilityMetadata extends \Google\Collection
{
  protected $collection_key = 'requiredCapabilities';
  
  public $requiredCapabilities;

  
  public function setRequiredCapabilities($requiredCapabilities)
  {
    $this->requiredCapabilities = $requiredCapabilities;
  }
  
  public function getRequiredCapabilities()
  {
    return $this->requiredCapabilities;
  }
}


class_alias(AppsDynamiteCardCapabilityMetadata::class, 'Google_Service_CloudSearch_AppsDynamiteCardCapabilityMetadata');

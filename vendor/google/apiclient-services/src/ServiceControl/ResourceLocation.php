<?php


namespace Google\Service\ServiceControl;

class ResourceLocation extends \Google\Collection
{
  protected $collection_key = 'originalLocations';
  
  public $currentLocations;
  
  public $originalLocations;

  
  public function setCurrentLocations($currentLocations)
  {
    $this->currentLocations = $currentLocations;
  }
  
  public function getCurrentLocations()
  {
    return $this->currentLocations;
  }
  
  public function setOriginalLocations($originalLocations)
  {
    $this->originalLocations = $originalLocations;
  }
  
  public function getOriginalLocations()
  {
    return $this->originalLocations;
  }
}


class_alias(ResourceLocation::class, 'Google_Service_ServiceControl_ResourceLocation');

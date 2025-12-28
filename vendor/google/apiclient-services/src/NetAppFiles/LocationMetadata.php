<?php


namespace Google\Service\NetAppFiles;

class LocationMetadata extends \Google\Collection
{
  protected $collection_key = 'supportedServiceLevels';
  
  public $hasVcp;
  
  public $supportedFlexPerformance;
  
  public $supportedServiceLevels;

  
  public function setHasVcp($hasVcp)
  {
    $this->hasVcp = $hasVcp;
  }
  
  public function getHasVcp()
  {
    return $this->hasVcp;
  }
  
  public function setSupportedFlexPerformance($supportedFlexPerformance)
  {
    $this->supportedFlexPerformance = $supportedFlexPerformance;
  }
  
  public function getSupportedFlexPerformance()
  {
    return $this->supportedFlexPerformance;
  }
  
  public function setSupportedServiceLevels($supportedServiceLevels)
  {
    $this->supportedServiceLevels = $supportedServiceLevels;
  }
  
  public function getSupportedServiceLevels()
  {
    return $this->supportedServiceLevels;
  }
}


class_alias(LocationMetadata::class, 'Google_Service_NetAppFiles_LocationMetadata');

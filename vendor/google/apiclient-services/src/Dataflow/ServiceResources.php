<?php


namespace Google\Service\Dataflow;

class ServiceResources extends \Google\Collection
{
  protected $collection_key = 'zones';
  
  public $zones;

  
  public function setZones($zones)
  {
    $this->zones = $zones;
  }
  
  public function getZones()
  {
    return $this->zones;
  }
}


class_alias(ServiceResources::class, 'Google_Service_Dataflow_ServiceResources');

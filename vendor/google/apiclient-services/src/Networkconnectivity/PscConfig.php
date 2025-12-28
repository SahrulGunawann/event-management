<?php


namespace Google\Service\Networkconnectivity;

class PscConfig extends \Google\Collection
{
  
  public const PRODUCER_INSTANCE_LOCATION_PRODUCER_INSTANCE_LOCATION_UNSPECIFIED = 'PRODUCER_INSTANCE_LOCATION_UNSPECIFIED';
  
  public const PRODUCER_INSTANCE_LOCATION_CUSTOM_RESOURCE_HIERARCHY_LEVELS = 'CUSTOM_RESOURCE_HIERARCHY_LEVELS';
  protected $collection_key = 'subnetworks';
  
  public $allowedGoogleProducersResourceHierarchyLevel;
  
  public $limit;
  
  public $producerInstanceLocation;
  
  public $subnetworks;

  
  public function setAllowedGoogleProducersResourceHierarchyLevel($allowedGoogleProducersResourceHierarchyLevel)
  {
    $this->allowedGoogleProducersResourceHierarchyLevel = $allowedGoogleProducersResourceHierarchyLevel;
  }
  
  public function getAllowedGoogleProducersResourceHierarchyLevel()
  {
    return $this->allowedGoogleProducersResourceHierarchyLevel;
  }
  
  public function setLimit($limit)
  {
    $this->limit = $limit;
  }
  
  public function getLimit()
  {
    return $this->limit;
  }
  
  public function setProducerInstanceLocation($producerInstanceLocation)
  {
    $this->producerInstanceLocation = $producerInstanceLocation;
  }
  
  public function getProducerInstanceLocation()
  {
    return $this->producerInstanceLocation;
  }
  
  public function setSubnetworks($subnetworks)
  {
    $this->subnetworks = $subnetworks;
  }
  
  public function getSubnetworks()
  {
    return $this->subnetworks;
  }
}


class_alias(PscConfig::class, 'Google_Service_Networkconnectivity_PscConfig');

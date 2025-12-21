<?php


namespace Google\Service\TrafficDirectorService;

class InlineScopedRouteConfigs extends \Google\Collection
{
  protected $collection_key = 'scopedRouteConfigs';
  
  public $lastUpdated;
  
  public $name;
  
  public $scopedRouteConfigs;

  
  public function setLastUpdated($lastUpdated)
  {
    $this->lastUpdated = $lastUpdated;
  }
  
  public function getLastUpdated()
  {
    return $this->lastUpdated;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setScopedRouteConfigs($scopedRouteConfigs)
  {
    $this->scopedRouteConfigs = $scopedRouteConfigs;
  }
  
  public function getScopedRouteConfigs()
  {
    return $this->scopedRouteConfigs;
  }
}


class_alias(InlineScopedRouteConfigs::class, 'Google_Service_TrafficDirectorService_InlineScopedRouteConfigs');

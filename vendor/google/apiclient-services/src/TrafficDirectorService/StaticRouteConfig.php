<?php


namespace Google\Service\TrafficDirectorService;

class StaticRouteConfig extends \Google\Model
{
  
  public $lastUpdated;
  
  public $routeConfig;

  
  public function setLastUpdated($lastUpdated)
  {
    $this->lastUpdated = $lastUpdated;
  }
  
  public function getLastUpdated()
  {
    return $this->lastUpdated;
  }
  
  public function setRouteConfig($routeConfig)
  {
    $this->routeConfig = $routeConfig;
  }
  
  public function getRouteConfig()
  {
    return $this->routeConfig;
  }
}


class_alias(StaticRouteConfig::class, 'Google_Service_TrafficDirectorService_StaticRouteConfig');

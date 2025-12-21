<?php


namespace Google\Service\TrafficDirectorService;

class StaticEndpointConfig extends \Google\Model
{
  
  public $endpointConfig;
  
  public $lastUpdated;

  
  public function setEndpointConfig($endpointConfig)
  {
    $this->endpointConfig = $endpointConfig;
  }
  
  public function getEndpointConfig()
  {
    return $this->endpointConfig;
  }
  
  public function setLastUpdated($lastUpdated)
  {
    $this->lastUpdated = $lastUpdated;
  }
  
  public function getLastUpdated()
  {
    return $this->lastUpdated;
  }
}


class_alias(StaticEndpointConfig::class, 'Google_Service_TrafficDirectorService_StaticEndpointConfig');

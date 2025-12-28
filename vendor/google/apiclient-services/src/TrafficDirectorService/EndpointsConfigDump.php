<?php


namespace Google\Service\TrafficDirectorService;

class EndpointsConfigDump extends \Google\Collection
{
  protected $collection_key = 'staticEndpointConfigs';
  protected $dynamicEndpointConfigsType = DynamicEndpointConfig::class;
  protected $dynamicEndpointConfigsDataType = 'array';
  protected $staticEndpointConfigsType = StaticEndpointConfig::class;
  protected $staticEndpointConfigsDataType = 'array';

  
  public function setDynamicEndpointConfigs($dynamicEndpointConfigs)
  {
    $this->dynamicEndpointConfigs = $dynamicEndpointConfigs;
  }
  
  public function getDynamicEndpointConfigs()
  {
    return $this->dynamicEndpointConfigs;
  }
  
  public function setStaticEndpointConfigs($staticEndpointConfigs)
  {
    $this->staticEndpointConfigs = $staticEndpointConfigs;
  }
  
  public function getStaticEndpointConfigs()
  {
    return $this->staticEndpointConfigs;
  }
}


class_alias(EndpointsConfigDump::class, 'Google_Service_TrafficDirectorService_EndpointsConfigDump');

<?php


namespace Google\Service\TrafficDirectorService;

class RoutesConfigDump extends \Google\Collection
{
  protected $collection_key = 'staticRouteConfigs';
  protected $dynamicRouteConfigsType = DynamicRouteConfig::class;
  protected $dynamicRouteConfigsDataType = 'array';
  protected $staticRouteConfigsType = StaticRouteConfig::class;
  protected $staticRouteConfigsDataType = 'array';

  
  public function setDynamicRouteConfigs($dynamicRouteConfigs)
  {
    $this->dynamicRouteConfigs = $dynamicRouteConfigs;
  }
  
  public function getDynamicRouteConfigs()
  {
    return $this->dynamicRouteConfigs;
  }
  
  public function setStaticRouteConfigs($staticRouteConfigs)
  {
    $this->staticRouteConfigs = $staticRouteConfigs;
  }
  
  public function getStaticRouteConfigs()
  {
    return $this->staticRouteConfigs;
  }
}


class_alias(RoutesConfigDump::class, 'Google_Service_TrafficDirectorService_RoutesConfigDump');

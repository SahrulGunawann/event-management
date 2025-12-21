<?php


namespace Google\Service\TrafficDirectorService;

class ScopedRoutesConfigDump extends \Google\Collection
{
  protected $collection_key = 'inlineScopedRouteConfigs';
  protected $dynamicScopedRouteConfigsType = DynamicScopedRouteConfigs::class;
  protected $dynamicScopedRouteConfigsDataType = 'array';
  protected $inlineScopedRouteConfigsType = InlineScopedRouteConfigs::class;
  protected $inlineScopedRouteConfigsDataType = 'array';

  
  public function setDynamicScopedRouteConfigs($dynamicScopedRouteConfigs)
  {
    $this->dynamicScopedRouteConfigs = $dynamicScopedRouteConfigs;
  }
  
  public function getDynamicScopedRouteConfigs()
  {
    return $this->dynamicScopedRouteConfigs;
  }
  
  public function setInlineScopedRouteConfigs($inlineScopedRouteConfigs)
  {
    $this->inlineScopedRouteConfigs = $inlineScopedRouteConfigs;
  }
  
  public function getInlineScopedRouteConfigs()
  {
    return $this->inlineScopedRouteConfigs;
  }
}


class_alias(ScopedRoutesConfigDump::class, 'Google_Service_TrafficDirectorService_ScopedRoutesConfigDump');

<?php


namespace Google\Service\AppHub;

class LookupDiscoveredServiceResponse extends \Google\Model
{
  protected $discoveredServiceType = DiscoveredService::class;
  protected $discoveredServiceDataType = '';

  
  public function setDiscoveredService(DiscoveredService $discoveredService)
  {
    $this->discoveredService = $discoveredService;
  }
  
  public function getDiscoveredService()
  {
    return $this->discoveredService;
  }
}


class_alias(LookupDiscoveredServiceResponse::class, 'Google_Service_AppHub_LookupDiscoveredServiceResponse');

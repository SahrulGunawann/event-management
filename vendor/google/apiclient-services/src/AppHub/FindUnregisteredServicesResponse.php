<?php


namespace Google\Service\AppHub;

class FindUnregisteredServicesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $discoveredServices;
  protected $discoveredServicesType = DiscoveredService::class;
  protected $discoveredServicesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setDiscoveredServices($discoveredServices)
  {
    $this->discoveredServices = $discoveredServices;
  }
  
  public function getDiscoveredServices()
  {
    return $this->discoveredServices;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(FindUnregisteredServicesResponse::class, 'Google_Service_AppHub_FindUnregisteredServicesResponse');

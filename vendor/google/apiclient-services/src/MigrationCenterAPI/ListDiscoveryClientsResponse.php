<?php


namespace Google\Service\MigrationCenterAPI;

class ListDiscoveryClientsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $discoveryClientsType = DiscoveryClient::class;
  protected $discoveryClientsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setDiscoveryClients($discoveryClients)
  {
    $this->discoveryClients = $discoveryClients;
  }
  
  public function getDiscoveryClients()
  {
    return $this->discoveryClients;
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


class_alias(ListDiscoveryClientsResponse::class, 'Google_Service_MigrationCenterAPI_ListDiscoveryClientsResponse');

<?php


namespace Google\Service\BeyondCorp;

class ListClientConnectorServicesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $clientConnectorServicesType = ClientConnectorService::class;
  protected $clientConnectorServicesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setClientConnectorServices($clientConnectorServices)
  {
    $this->clientConnectorServices = $clientConnectorServices;
  }
  
  public function getClientConnectorServices()
  {
    return $this->clientConnectorServices;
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


class_alias(ListClientConnectorServicesResponse::class, 'Google_Service_BeyondCorp_ListClientConnectorServicesResponse');

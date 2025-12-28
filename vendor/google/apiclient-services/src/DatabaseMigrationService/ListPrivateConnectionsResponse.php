<?php


namespace Google\Service\DatabaseMigrationService;

class ListPrivateConnectionsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $privateConnectionsType = PrivateConnection::class;
  protected $privateConnectionsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPrivateConnections($privateConnections)
  {
    $this->privateConnections = $privateConnections;
  }
  
  public function getPrivateConnections()
  {
    return $this->privateConnections;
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


class_alias(ListPrivateConnectionsResponse::class, 'Google_Service_DatabaseMigrationService_ListPrivateConnectionsResponse');

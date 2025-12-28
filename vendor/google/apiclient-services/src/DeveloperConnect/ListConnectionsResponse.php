<?php


namespace Google\Service\DeveloperConnect;

class ListConnectionsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $connectionsType = Connection::class;
  protected $connectionsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setConnections($connections)
  {
    $this->connections = $connections;
  }
  
  public function getConnections()
  {
    return $this->connections;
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


class_alias(ListConnectionsResponse::class, 'Google_Service_DeveloperConnect_ListConnectionsResponse');

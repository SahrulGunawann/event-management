<?php


namespace Google\Service\BigQueryConnectionService;

class ListConnectionsResponse extends \Google\Collection
{
  protected $collection_key = 'connections';
  protected $connectionsType = Connection::class;
  protected $connectionsDataType = 'array';
  
  public $nextPageToken;

  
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
}


class_alias(ListConnectionsResponse::class, 'Google_Service_BigQueryConnectionService_ListConnectionsResponse');

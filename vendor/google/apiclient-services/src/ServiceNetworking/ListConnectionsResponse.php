<?php


namespace Google\Service\ServiceNetworking;

class ListConnectionsResponse extends \Google\Collection
{
  protected $collection_key = 'connections';
  protected $connectionsType = Connection::class;
  protected $connectionsDataType = 'array';

  
  public function setConnections($connections)
  {
    $this->connections = $connections;
  }
  
  public function getConnections()
  {
    return $this->connections;
  }
}


class_alias(ListConnectionsResponse::class, 'Google_Service_ServiceNetworking_ListConnectionsResponse');

<?php


namespace Google\Service\CloudRedis;

class ClusterEndpoint extends \Google\Collection
{
  protected $collection_key = 'connections';
  protected $connectionsType = ConnectionDetail::class;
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


class_alias(ClusterEndpoint::class, 'Google_Service_CloudRedis_ClusterEndpoint');

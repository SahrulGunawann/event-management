<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaListConnectionsResponse extends \Google\Collection
{
  protected $collection_key = 'connections';
  protected $connectionsType = GoogleCloudConnectorsV1Connection::class;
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


class_alias(GoogleCloudIntegrationsV1alphaListConnectionsResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaListConnectionsResponse');

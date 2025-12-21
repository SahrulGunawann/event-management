<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2SearchConnectionsResponse extends \Google\Collection
{
  protected $collection_key = 'connections';
  protected $connectionsType = GooglePrivacyDlpV2Connection::class;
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


class_alias(GooglePrivacyDlpV2SearchConnectionsResponse::class, 'Google_Service_DLP_GooglePrivacyDlpV2SearchConnectionsResponse');

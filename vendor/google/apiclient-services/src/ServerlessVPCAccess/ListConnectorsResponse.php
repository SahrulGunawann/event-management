<?php


namespace Google\Service\ServerlessVPCAccess;

class ListConnectorsResponse extends \Google\Collection
{
  protected $collection_key = 'connectors';
  protected $connectorsType = Connector::class;
  protected $connectorsDataType = 'array';
  
  public $nextPageToken;

  
  public function setConnectors($connectors)
  {
    $this->connectors = $connectors;
  }
  
  public function getConnectors()
  {
    return $this->connectors;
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


class_alias(ListConnectorsResponse::class, 'Google_Service_ServerlessVPCAccess_ListConnectorsResponse');

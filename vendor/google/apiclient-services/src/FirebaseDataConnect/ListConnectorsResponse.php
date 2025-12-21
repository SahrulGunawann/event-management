<?php


namespace Google\Service\FirebaseDataConnect;

class ListConnectorsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $connectorsType = Connector::class;
  protected $connectorsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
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
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListConnectorsResponse::class, 'Google_Service_FirebaseDataConnect_ListConnectorsResponse');

<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpAppconnectionsV1alphaListAppConnectionsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $appConnectionsType = GoogleCloudBeyondcorpAppconnectionsV1alphaAppConnection::class;
  protected $appConnectionsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setAppConnections($appConnections)
  {
    $this->appConnections = $appConnections;
  }
  
  public function getAppConnections()
  {
    return $this->appConnections;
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


class_alias(GoogleCloudBeyondcorpAppconnectionsV1alphaListAppConnectionsResponse::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpAppconnectionsV1alphaListAppConnectionsResponse');

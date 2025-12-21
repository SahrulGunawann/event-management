<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpAppconnectorsV1ListAppConnectorsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $appConnectorsType = GoogleCloudBeyondcorpAppconnectorsV1AppConnector::class;
  protected $appConnectorsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setAppConnectors($appConnectors)
  {
    $this->appConnectors = $appConnectors;
  }
  
  public function getAppConnectors()
  {
    return $this->appConnectors;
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


class_alias(GoogleCloudBeyondcorpAppconnectorsV1ListAppConnectorsResponse::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpAppconnectorsV1ListAppConnectorsResponse');

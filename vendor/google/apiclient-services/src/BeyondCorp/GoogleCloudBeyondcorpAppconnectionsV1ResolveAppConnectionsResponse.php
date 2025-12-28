<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpAppconnectionsV1ResolveAppConnectionsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $appConnectionDetailsType = GoogleCloudBeyondcorpAppconnectionsV1ResolveAppConnectionsResponseAppConnectionDetails::class;
  protected $appConnectionDetailsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setAppConnectionDetails($appConnectionDetails)
  {
    $this->appConnectionDetails = $appConnectionDetails;
  }
  
  public function getAppConnectionDetails()
  {
    return $this->appConnectionDetails;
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


class_alias(GoogleCloudBeyondcorpAppconnectionsV1ResolveAppConnectionsResponse::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpAppconnectionsV1ResolveAppConnectionsResponse');

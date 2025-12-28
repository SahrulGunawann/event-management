<?php


namespace Google\Service\BeyondCorp;

class ResolveConnectionsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $connectionDetailsType = ConnectionDetails::class;
  protected $connectionDetailsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setConnectionDetails($connectionDetails)
  {
    $this->connectionDetails = $connectionDetails;
  }
  
  public function getConnectionDetails()
  {
    return $this->connectionDetails;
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


class_alias(ResolveConnectionsResponse::class, 'Google_Service_BeyondCorp_ResolveConnectionsResponse');

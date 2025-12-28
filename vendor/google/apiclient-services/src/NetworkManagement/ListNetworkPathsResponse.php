<?php


namespace Google\Service\NetworkManagement;

class ListNetworkPathsResponse extends \Google\Collection
{
  protected $collection_key = 'networkPaths';
  protected $networkPathsType = NetworkPath::class;
  protected $networkPathsDataType = 'array';
  
  public $nextPageToken;

  
  public function setNetworkPaths($networkPaths)
  {
    $this->networkPaths = $networkPaths;
  }
  
  public function getNetworkPaths()
  {
    return $this->networkPaths;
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


class_alias(ListNetworkPathsResponse::class, 'Google_Service_NetworkManagement_ListNetworkPathsResponse');

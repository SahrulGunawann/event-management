<?php


namespace Google\Service\GKEOnPrem;

class ListBareMetalClustersResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $bareMetalClustersType = BareMetalCluster::class;
  protected $bareMetalClustersDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setBareMetalClusters($bareMetalClusters)
  {
    $this->bareMetalClusters = $bareMetalClusters;
  }
  
  public function getBareMetalClusters()
  {
    return $this->bareMetalClusters;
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


class_alias(ListBareMetalClustersResponse::class, 'Google_Service_GKEOnPrem_ListBareMetalClustersResponse');

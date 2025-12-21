<?php


namespace Google\Service\GKEOnPrem;

class ListBareMetalAdminClustersResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $bareMetalAdminClustersType = BareMetalAdminCluster::class;
  protected $bareMetalAdminClustersDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setBareMetalAdminClusters($bareMetalAdminClusters)
  {
    $this->bareMetalAdminClusters = $bareMetalAdminClusters;
  }
  
  public function getBareMetalAdminClusters()
  {
    return $this->bareMetalAdminClusters;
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


class_alias(ListBareMetalAdminClustersResponse::class, 'Google_Service_GKEOnPrem_ListBareMetalAdminClustersResponse');

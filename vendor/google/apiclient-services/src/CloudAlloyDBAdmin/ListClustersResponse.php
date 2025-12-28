<?php


namespace Google\Service\CloudAlloyDBAdmin;

class ListClustersResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $clustersType = Cluster::class;
  protected $clustersDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setClusters($clusters)
  {
    $this->clusters = $clusters;
  }
  
  public function getClusters()
  {
    return $this->clusters;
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


class_alias(ListClustersResponse::class, 'Google_Service_CloudAlloyDBAdmin_ListClustersResponse');

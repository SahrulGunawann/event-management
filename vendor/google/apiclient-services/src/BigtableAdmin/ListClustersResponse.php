<?php


namespace Google\Service\BigtableAdmin;

class ListClustersResponse extends \Google\Collection
{
  protected $collection_key = 'failedLocations';
  protected $clustersType = Cluster::class;
  protected $clustersDataType = 'array';
  
  public $failedLocations;
  
  public $nextPageToken;

  
  public function setClusters($clusters)
  {
    $this->clusters = $clusters;
  }
  
  public function getClusters()
  {
    return $this->clusters;
  }
  
  public function setFailedLocations($failedLocations)
  {
    $this->failedLocations = $failedLocations;
  }
  
  public function getFailedLocations()
  {
    return $this->failedLocations;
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


class_alias(ListClustersResponse::class, 'Google_Service_BigtableAdmin_ListClustersResponse');

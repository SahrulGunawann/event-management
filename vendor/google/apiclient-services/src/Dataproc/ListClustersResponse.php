<?php


namespace Google\Service\Dataproc;

class ListClustersResponse extends \Google\Collection
{
  protected $collection_key = 'clusters';
  protected $clustersType = Cluster::class;
  protected $clustersDataType = 'array';
  
  public $nextPageToken;

  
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
}


class_alias(ListClustersResponse::class, 'Google_Service_Dataproc_ListClustersResponse');

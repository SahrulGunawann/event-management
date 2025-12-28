<?php


namespace Google\Service\ManagedKafka;

class ListConnectClustersResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $connectClustersType = ConnectCluster::class;
  protected $connectClustersDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setConnectClusters($connectClusters)
  {
    $this->connectClusters = $connectClusters;
  }
  
  public function getConnectClusters()
  {
    return $this->connectClusters;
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


class_alias(ListConnectClustersResponse::class, 'Google_Service_ManagedKafka_ListConnectClustersResponse');

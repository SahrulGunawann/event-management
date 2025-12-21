<?php


namespace Google\Service\OracleDatabase;

class ListCloudVmClustersResponse extends \Google\Collection
{
  protected $collection_key = 'cloudVmClusters';
  protected $cloudVmClustersType = CloudVmCluster::class;
  protected $cloudVmClustersDataType = 'array';
  
  public $nextPageToken;

  
  public function setCloudVmClusters($cloudVmClusters)
  {
    $this->cloudVmClusters = $cloudVmClusters;
  }
  
  public function getCloudVmClusters()
  {
    return $this->cloudVmClusters;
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


class_alias(ListCloudVmClustersResponse::class, 'Google_Service_OracleDatabase_ListCloudVmClustersResponse');

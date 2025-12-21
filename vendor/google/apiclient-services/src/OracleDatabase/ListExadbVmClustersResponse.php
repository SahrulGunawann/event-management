<?php


namespace Google\Service\OracleDatabase;

class ListExadbVmClustersResponse extends \Google\Collection
{
  protected $collection_key = 'exadbVmClusters';
  protected $exadbVmClustersType = ExadbVmCluster::class;
  protected $exadbVmClustersDataType = 'array';
  
  public $nextPageToken;

  
  public function setExadbVmClusters($exadbVmClusters)
  {
    $this->exadbVmClusters = $exadbVmClusters;
  }
  
  public function getExadbVmClusters()
  {
    return $this->exadbVmClusters;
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


class_alias(ListExadbVmClustersResponse::class, 'Google_Service_OracleDatabase_ListExadbVmClustersResponse');

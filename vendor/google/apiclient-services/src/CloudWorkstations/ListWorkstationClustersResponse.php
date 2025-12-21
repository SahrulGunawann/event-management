<?php


namespace Google\Service\CloudWorkstations;

class ListWorkstationClustersResponse extends \Google\Collection
{
  protected $collection_key = 'workstationClusters';
  
  public $nextPageToken;
  
  public $unreachable;
  protected $workstationClustersType = WorkstationCluster::class;
  protected $workstationClustersDataType = 'array';

  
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
  
  public function setWorkstationClusters($workstationClusters)
  {
    $this->workstationClusters = $workstationClusters;
  }
  
  public function getWorkstationClusters()
  {
    return $this->workstationClusters;
  }
}


class_alias(ListWorkstationClustersResponse::class, 'Google_Service_CloudWorkstations_ListWorkstationClustersResponse');

<?php


namespace Google\Service\GKEOnPrem;

class ListVmwareAdminClustersResponse extends \Google\Collection
{
  protected $collection_key = 'vmwareAdminClusters';
  
  public $nextPageToken;
  
  public $unreachable;
  protected $vmwareAdminClustersType = VmwareAdminCluster::class;
  protected $vmwareAdminClustersDataType = 'array';

  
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
  
  public function setVmwareAdminClusters($vmwareAdminClusters)
  {
    $this->vmwareAdminClusters = $vmwareAdminClusters;
  }
  
  public function getVmwareAdminClusters()
  {
    return $this->vmwareAdminClusters;
  }
}


class_alias(ListVmwareAdminClustersResponse::class, 'Google_Service_GKEOnPrem_ListVmwareAdminClustersResponse');

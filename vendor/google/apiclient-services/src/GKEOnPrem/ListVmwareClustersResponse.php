<?php


namespace Google\Service\GKEOnPrem;

class ListVmwareClustersResponse extends \Google\Collection
{
  protected $collection_key = 'vmwareClusters';
  
  public $nextPageToken;
  
  public $unreachable;
  protected $vmwareClustersType = VmwareCluster::class;
  protected $vmwareClustersDataType = 'array';

  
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
  
  public function setVmwareClusters($vmwareClusters)
  {
    $this->vmwareClusters = $vmwareClusters;
  }
  
  public function getVmwareClusters()
  {
    return $this->vmwareClusters;
  }
}


class_alias(ListVmwareClustersResponse::class, 'Google_Service_GKEOnPrem_ListVmwareClustersResponse');

<?php


namespace Google\Service\GKEOnPrem;

class ListVmwareNodePoolsResponse extends \Google\Collection
{
  protected $collection_key = 'vmwareNodePools';
  
  public $nextPageToken;
  
  public $unreachable;
  protected $vmwareNodePoolsType = VmwareNodePool::class;
  protected $vmwareNodePoolsDataType = 'array';

  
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
  
  public function setVmwareNodePools($vmwareNodePools)
  {
    $this->vmwareNodePools = $vmwareNodePools;
  }
  
  public function getVmwareNodePools()
  {
    return $this->vmwareNodePools;
  }
}


class_alias(ListVmwareNodePoolsResponse::class, 'Google_Service_GKEOnPrem_ListVmwareNodePoolsResponse');

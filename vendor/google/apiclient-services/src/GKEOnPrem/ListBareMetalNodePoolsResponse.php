<?php


namespace Google\Service\GKEOnPrem;

class ListBareMetalNodePoolsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $bareMetalNodePoolsType = BareMetalNodePool::class;
  protected $bareMetalNodePoolsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setBareMetalNodePools($bareMetalNodePools)
  {
    $this->bareMetalNodePools = $bareMetalNodePools;
  }
  
  public function getBareMetalNodePools()
  {
    return $this->bareMetalNodePools;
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


class_alias(ListBareMetalNodePoolsResponse::class, 'Google_Service_GKEOnPrem_ListBareMetalNodePoolsResponse');

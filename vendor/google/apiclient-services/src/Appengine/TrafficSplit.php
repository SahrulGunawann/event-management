<?php


namespace Google\Service\Appengine;

class TrafficSplit extends \Google\Model
{
  
  public const SHARD_BY_UNSPECIFIED = 'UNSPECIFIED';
  
  public const SHARD_BY_COOKIE = 'COOKIE';
  
  public const SHARD_BY_IP = 'IP';
  
  public const SHARD_BY_RANDOM = 'RANDOM';
  
  public $allocations;
  
  public $shardBy;

  public function setAllocations($allocations)
  {
    $this->allocations = $allocations;
  }
  public function getAllocations()
  {
    return $this->allocations;
  }
  
  public function setShardBy($shardBy)
  {
    $this->shardBy = $shardBy;
  }
  
  public function getShardBy()
  {
    return $this->shardBy;
  }
}


class_alias(TrafficSplit::class, 'Google_Service_Appengine_TrafficSplit');

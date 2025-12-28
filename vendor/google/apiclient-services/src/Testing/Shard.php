<?php


namespace Google\Service\Testing;

class Shard extends \Google\Model
{
  
  public $estimatedShardDuration;
  
  public $numShards;
  
  public $shardIndex;
  protected $testTargetsForShardType = TestTargetsForShard::class;
  protected $testTargetsForShardDataType = '';

  
  public function setEstimatedShardDuration($estimatedShardDuration)
  {
    $this->estimatedShardDuration = $estimatedShardDuration;
  }
  
  public function getEstimatedShardDuration()
  {
    return $this->estimatedShardDuration;
  }
  
  public function setNumShards($numShards)
  {
    $this->numShards = $numShards;
  }
  
  public function getNumShards()
  {
    return $this->numShards;
  }
  
  public function setShardIndex($shardIndex)
  {
    $this->shardIndex = $shardIndex;
  }
  
  public function getShardIndex()
  {
    return $this->shardIndex;
  }
  
  public function setTestTargetsForShard(TestTargetsForShard $testTargetsForShard)
  {
    $this->testTargetsForShard = $testTargetsForShard;
  }
  
  public function getTestTargetsForShard()
  {
    return $this->testTargetsForShard;
  }
}


class_alias(Shard::class, 'Google_Service_Testing_Shard');

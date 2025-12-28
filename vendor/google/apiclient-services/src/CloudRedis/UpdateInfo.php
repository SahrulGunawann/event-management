<?php


namespace Google\Service\CloudRedis;

class UpdateInfo extends \Google\Model
{
  
  public const TARGET_NODE_TYPE_NODE_TYPE_UNSPECIFIED = 'NODE_TYPE_UNSPECIFIED';
  
  public const TARGET_NODE_TYPE_REDIS_SHARED_CORE_NANO = 'REDIS_SHARED_CORE_NANO';
  
  public const TARGET_NODE_TYPE_REDIS_HIGHMEM_MEDIUM = 'REDIS_HIGHMEM_MEDIUM';
  
  public const TARGET_NODE_TYPE_REDIS_HIGHMEM_XLARGE = 'REDIS_HIGHMEM_XLARGE';
  
  public const TARGET_NODE_TYPE_REDIS_STANDARD_SMALL = 'REDIS_STANDARD_SMALL';
  
  public $targetNodeType;
  
  public $targetReplicaCount;
  
  public $targetShardCount;

  
  public function setTargetNodeType($targetNodeType)
  {
    $this->targetNodeType = $targetNodeType;
  }
  
  public function getTargetNodeType()
  {
    return $this->targetNodeType;
  }
  
  public function setTargetReplicaCount($targetReplicaCount)
  {
    $this->targetReplicaCount = $targetReplicaCount;
  }
  
  public function getTargetReplicaCount()
  {
    return $this->targetReplicaCount;
  }
  
  public function setTargetShardCount($targetShardCount)
  {
    $this->targetShardCount = $targetShardCount;
  }
  
  public function getTargetShardCount()
  {
    return $this->targetShardCount;
  }
}


class_alias(UpdateInfo::class, 'Google_Service_CloudRedis_UpdateInfo');

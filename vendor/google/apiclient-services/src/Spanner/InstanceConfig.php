<?php


namespace Google\Service\Spanner;

class InstanceConfig extends \Google\Collection
{
  
  public const CONFIG_TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const CONFIG_TYPE_GOOGLE_MANAGED = 'GOOGLE_MANAGED';
  
  public const CONFIG_TYPE_USER_MANAGED = 'USER_MANAGED';
  
  public const FREE_INSTANCE_AVAILABILITY_FREE_INSTANCE_AVAILABILITY_UNSPECIFIED = 'FREE_INSTANCE_AVAILABILITY_UNSPECIFIED';
  
  public const FREE_INSTANCE_AVAILABILITY_AVAILABLE = 'AVAILABLE';
  
  public const FREE_INSTANCE_AVAILABILITY_UNSUPPORTED = 'UNSUPPORTED';
  
  public const FREE_INSTANCE_AVAILABILITY_DISABLED = 'DISABLED';
  
  public const FREE_INSTANCE_AVAILABILITY_QUOTA_EXCEEDED = 'QUOTA_EXCEEDED';
  
  public const QUORUM_TYPE_QUORUM_TYPE_UNSPECIFIED = 'QUORUM_TYPE_UNSPECIFIED';
  
  public const QUORUM_TYPE_REGION = 'REGION';
  
  public const QUORUM_TYPE_DUAL_REGION = 'DUAL_REGION';
  
  public const QUORUM_TYPE_MULTI_REGION = 'MULTI_REGION';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_READY = 'READY';
  protected $collection_key = 'replicas';
  
  public $baseConfig;
  
  public $configType;
  
  public $displayName;
  
  public $etag;
  
  public $freeInstanceAvailability;
  
  public $labels;
  
  public $leaderOptions;
  
  public $name;
  protected $optionalReplicasType = ReplicaInfo::class;
  protected $optionalReplicasDataType = 'array';
  
  public $quorumType;
  
  public $reconciling;
  protected $replicasType = ReplicaInfo::class;
  protected $replicasDataType = 'array';
  
  public $state;
  
  public $storageLimitPerProcessingUnit;

  
  public function setBaseConfig($baseConfig)
  {
    $this->baseConfig = $baseConfig;
  }
  
  public function getBaseConfig()
  {
    return $this->baseConfig;
  }
  
  public function setConfigType($configType)
  {
    $this->configType = $configType;
  }
  
  public function getConfigType()
  {
    return $this->configType;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setFreeInstanceAvailability($freeInstanceAvailability)
  {
    $this->freeInstanceAvailability = $freeInstanceAvailability;
  }
  
  public function getFreeInstanceAvailability()
  {
    return $this->freeInstanceAvailability;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLeaderOptions($leaderOptions)
  {
    $this->leaderOptions = $leaderOptions;
  }
  
  public function getLeaderOptions()
  {
    return $this->leaderOptions;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOptionalReplicas($optionalReplicas)
  {
    $this->optionalReplicas = $optionalReplicas;
  }
  
  public function getOptionalReplicas()
  {
    return $this->optionalReplicas;
  }
  
  public function setQuorumType($quorumType)
  {
    $this->quorumType = $quorumType;
  }
  
  public function getQuorumType()
  {
    return $this->quorumType;
  }
  
  public function setReconciling($reconciling)
  {
    $this->reconciling = $reconciling;
  }
  
  public function getReconciling()
  {
    return $this->reconciling;
  }
  
  public function setReplicas($replicas)
  {
    $this->replicas = $replicas;
  }
  
  public function getReplicas()
  {
    return $this->replicas;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStorageLimitPerProcessingUnit($storageLimitPerProcessingUnit)
  {
    $this->storageLimitPerProcessingUnit = $storageLimitPerProcessingUnit;
  }
  
  public function getStorageLimitPerProcessingUnit()
  {
    return $this->storageLimitPerProcessingUnit;
  }
}


class_alias(InstanceConfig::class, 'Google_Service_Spanner_InstanceConfig');

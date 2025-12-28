<?php


namespace Google\Service\Spanner;

class Instance extends \Google\Collection
{
  
  public const DEFAULT_BACKUP_SCHEDULE_TYPE_DEFAULT_BACKUP_SCHEDULE_TYPE_UNSPECIFIED = 'DEFAULT_BACKUP_SCHEDULE_TYPE_UNSPECIFIED';
  
  public const DEFAULT_BACKUP_SCHEDULE_TYPE_NONE = 'NONE';
  
  public const DEFAULT_BACKUP_SCHEDULE_TYPE_AUTOMATIC = 'AUTOMATIC';
  
  public const EDITION_EDITION_UNSPECIFIED = 'EDITION_UNSPECIFIED';
  
  public const EDITION_STANDARD = 'STANDARD';
  
  public const EDITION_ENTERPRISE = 'ENTERPRISE';
  
  public const EDITION_ENTERPRISE_PLUS = 'ENTERPRISE_PLUS';
  
  public const INSTANCE_TYPE_INSTANCE_TYPE_UNSPECIFIED = 'INSTANCE_TYPE_UNSPECIFIED';
  
  public const INSTANCE_TYPE_PROVISIONED = 'PROVISIONED';
  
  public const INSTANCE_TYPE_FREE_INSTANCE = 'FREE_INSTANCE';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_READY = 'READY';
  protected $collection_key = 'replicaComputeCapacity';
  protected $autoscalingConfigType = AutoscalingConfig::class;
  protected $autoscalingConfigDataType = '';
  
  public $config;
  
  public $createTime;
  
  public $defaultBackupScheduleType;
  
  public $displayName;
  
  public $edition;
  
  public $endpointUris;
  protected $freeInstanceMetadataType = FreeInstanceMetadata::class;
  protected $freeInstanceMetadataDataType = '';
  
  public $instanceType;
  
  public $labels;
  
  public $name;
  
  public $nodeCount;
  
  public $processingUnits;
  protected $replicaComputeCapacityType = ReplicaComputeCapacity::class;
  protected $replicaComputeCapacityDataType = 'array';
  
  public $state;
  
  public $updateTime;

  
  public function setAutoscalingConfig(AutoscalingConfig $autoscalingConfig)
  {
    $this->autoscalingConfig = $autoscalingConfig;
  }
  
  public function getAutoscalingConfig()
  {
    return $this->autoscalingConfig;
  }
  
  public function setConfig($config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDefaultBackupScheduleType($defaultBackupScheduleType)
  {
    $this->defaultBackupScheduleType = $defaultBackupScheduleType;
  }
  
  public function getDefaultBackupScheduleType()
  {
    return $this->defaultBackupScheduleType;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEdition($edition)
  {
    $this->edition = $edition;
  }
  
  public function getEdition()
  {
    return $this->edition;
  }
  
  public function setEndpointUris($endpointUris)
  {
    $this->endpointUris = $endpointUris;
  }
  
  public function getEndpointUris()
  {
    return $this->endpointUris;
  }
  
  public function setFreeInstanceMetadata(FreeInstanceMetadata $freeInstanceMetadata)
  {
    $this->freeInstanceMetadata = $freeInstanceMetadata;
  }
  
  public function getFreeInstanceMetadata()
  {
    return $this->freeInstanceMetadata;
  }
  
  public function setInstanceType($instanceType)
  {
    $this->instanceType = $instanceType;
  }
  
  public function getInstanceType()
  {
    return $this->instanceType;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNodeCount($nodeCount)
  {
    $this->nodeCount = $nodeCount;
  }
  
  public function getNodeCount()
  {
    return $this->nodeCount;
  }
  
  public function setProcessingUnits($processingUnits)
  {
    $this->processingUnits = $processingUnits;
  }
  
  public function getProcessingUnits()
  {
    return $this->processingUnits;
  }
  
  public function setReplicaComputeCapacity($replicaComputeCapacity)
  {
    $this->replicaComputeCapacity = $replicaComputeCapacity;
  }
  
  public function getReplicaComputeCapacity()
  {
    return $this->replicaComputeCapacity;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Instance::class, 'Google_Service_Spanner_Instance');

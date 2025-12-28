<?php


namespace Google\Service\BigtableAdmin;

class ClusterState extends \Google\Collection
{
  
  public const REPLICATION_STATE_STATE_NOT_KNOWN = 'STATE_NOT_KNOWN';
  
  public const REPLICATION_STATE_INITIALIZING = 'INITIALIZING';
  
  public const REPLICATION_STATE_PLANNED_MAINTENANCE = 'PLANNED_MAINTENANCE';
  
  public const REPLICATION_STATE_UNPLANNED_MAINTENANCE = 'UNPLANNED_MAINTENANCE';
  
  public const REPLICATION_STATE_READY = 'READY';
  
  public const REPLICATION_STATE_READY_OPTIMIZING = 'READY_OPTIMIZING';
  protected $collection_key = 'encryptionInfo';
  protected $encryptionInfoType = EncryptionInfo::class;
  protected $encryptionInfoDataType = 'array';
  
  public $replicationState;

  
  public function setEncryptionInfo($encryptionInfo)
  {
    $this->encryptionInfo = $encryptionInfo;
  }
  
  public function getEncryptionInfo()
  {
    return $this->encryptionInfo;
  }
  
  public function setReplicationState($replicationState)
  {
    $this->replicationState = $replicationState;
  }
  
  public function getReplicationState()
  {
    return $this->replicationState;
  }
}


class_alias(ClusterState::class, 'Google_Service_BigtableAdmin_ClusterState');

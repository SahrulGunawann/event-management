<?php


namespace Google\Service\Bigquery;

class TableReplicationInfo extends \Google\Model
{
  
  public const REPLICATION_STATUS_REPLICATION_STATUS_UNSPECIFIED = 'REPLICATION_STATUS_UNSPECIFIED';
  
  public const REPLICATION_STATUS_ACTIVE = 'ACTIVE';
  
  public const REPLICATION_STATUS_SOURCE_DELETED = 'SOURCE_DELETED';
  
  public const REPLICATION_STATUS_PERMISSION_DENIED = 'PERMISSION_DENIED';
  
  public const REPLICATION_STATUS_UNSUPPORTED_CONFIGURATION = 'UNSUPPORTED_CONFIGURATION';
  
  public $replicatedSourceLastRefreshTime;
  protected $replicationErrorType = ErrorProto::class;
  protected $replicationErrorDataType = '';
  
  public $replicationIntervalMs;
  
  public $replicationStatus;
  protected $sourceTableType = TableReference::class;
  protected $sourceTableDataType = '';

  
  public function setReplicatedSourceLastRefreshTime($replicatedSourceLastRefreshTime)
  {
    $this->replicatedSourceLastRefreshTime = $replicatedSourceLastRefreshTime;
  }
  
  public function getReplicatedSourceLastRefreshTime()
  {
    return $this->replicatedSourceLastRefreshTime;
  }
  
  public function setReplicationError(ErrorProto $replicationError)
  {
    $this->replicationError = $replicationError;
  }
  
  public function getReplicationError()
  {
    return $this->replicationError;
  }
  
  public function setReplicationIntervalMs($replicationIntervalMs)
  {
    $this->replicationIntervalMs = $replicationIntervalMs;
  }
  
  public function getReplicationIntervalMs()
  {
    return $this->replicationIntervalMs;
  }
  
  public function setReplicationStatus($replicationStatus)
  {
    $this->replicationStatus = $replicationStatus;
  }
  
  public function getReplicationStatus()
  {
    return $this->replicationStatus;
  }
  
  public function setSourceTable(TableReference $sourceTable)
  {
    $this->sourceTable = $sourceTable;
  }
  
  public function getSourceTable()
  {
    return $this->sourceTable;
  }
}


class_alias(TableReplicationInfo::class, 'Google_Service_Bigquery_TableReplicationInfo');

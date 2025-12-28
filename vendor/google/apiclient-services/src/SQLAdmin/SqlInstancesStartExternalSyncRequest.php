<?php


namespace Google\Service\SQLAdmin;

class SqlInstancesStartExternalSyncRequest extends \Google\Model
{
  
  public const MIGRATION_TYPE_MIGRATION_TYPE_UNSPECIFIED = 'MIGRATION_TYPE_UNSPECIFIED';
  
  public const MIGRATION_TYPE_LOGICAL = 'LOGICAL';
  
  public const MIGRATION_TYPE_PHYSICAL = 'PHYSICAL';
  
  public const SYNC_MODE_EXTERNAL_SYNC_MODE_UNSPECIFIED = 'EXTERNAL_SYNC_MODE_UNSPECIFIED';
  
  public const SYNC_MODE_ONLINE = 'ONLINE';
  
  public const SYNC_MODE_OFFLINE = 'OFFLINE';
  
  public const SYNC_PARALLEL_LEVEL_EXTERNAL_SYNC_PARALLEL_LEVEL_UNSPECIFIED = 'EXTERNAL_SYNC_PARALLEL_LEVEL_UNSPECIFIED';
  
  public const SYNC_PARALLEL_LEVEL_MIN = 'MIN';
  
  public const SYNC_PARALLEL_LEVEL_OPTIMAL = 'OPTIMAL';
  
  public const SYNC_PARALLEL_LEVEL_MAX = 'MAX';
  
  public $migrationType;
  protected $mysqlSyncConfigType = MySqlSyncConfig::class;
  protected $mysqlSyncConfigDataType = '';
  
  public $replicaOverwriteEnabled;
  
  public $skipVerification;
  
  public $syncMode;
  
  public $syncParallelLevel;

  
  public function setMigrationType($migrationType)
  {
    $this->migrationType = $migrationType;
  }
  
  public function getMigrationType()
  {
    return $this->migrationType;
  }
  
  public function setMysqlSyncConfig(MySqlSyncConfig $mysqlSyncConfig)
  {
    $this->mysqlSyncConfig = $mysqlSyncConfig;
  }
  
  public function getMysqlSyncConfig()
  {
    return $this->mysqlSyncConfig;
  }
  
  public function setReplicaOverwriteEnabled($replicaOverwriteEnabled)
  {
    $this->replicaOverwriteEnabled = $replicaOverwriteEnabled;
  }
  
  public function getReplicaOverwriteEnabled()
  {
    return $this->replicaOverwriteEnabled;
  }
  
  public function setSkipVerification($skipVerification)
  {
    $this->skipVerification = $skipVerification;
  }
  
  public function getSkipVerification()
  {
    return $this->skipVerification;
  }
  
  public function setSyncMode($syncMode)
  {
    $this->syncMode = $syncMode;
  }
  
  public function getSyncMode()
  {
    return $this->syncMode;
  }
  
  public function setSyncParallelLevel($syncParallelLevel)
  {
    $this->syncParallelLevel = $syncParallelLevel;
  }
  
  public function getSyncParallelLevel()
  {
    return $this->syncParallelLevel;
  }
}


class_alias(SqlInstancesStartExternalSyncRequest::class, 'Google_Service_SQLAdmin_SqlInstancesStartExternalSyncRequest');

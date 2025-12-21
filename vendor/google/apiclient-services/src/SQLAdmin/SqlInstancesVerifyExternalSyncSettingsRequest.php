<?php


namespace Google\Service\SQLAdmin;

class SqlInstancesVerifyExternalSyncSettingsRequest extends \Google\Collection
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
  protected $collection_key = 'selectedObjects';
  
  public $migrationType;
  protected $mysqlSyncConfigType = MySqlSyncConfig::class;
  protected $mysqlSyncConfigDataType = '';
  protected $selectedObjectsType = ExternalSyncSelectedObject::class;
  protected $selectedObjectsDataType = 'array';
  
  public $syncMode;
  
  public $syncParallelLevel;
  
  public $verifyConnectionOnly;
  
  public $verifyReplicationOnly;

  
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
  
  public function setSelectedObjects($selectedObjects)
  {
    $this->selectedObjects = $selectedObjects;
  }
  
  public function getSelectedObjects()
  {
    return $this->selectedObjects;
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
  
  public function setVerifyConnectionOnly($verifyConnectionOnly)
  {
    $this->verifyConnectionOnly = $verifyConnectionOnly;
  }
  
  public function getVerifyConnectionOnly()
  {
    return $this->verifyConnectionOnly;
  }
  
  public function setVerifyReplicationOnly($verifyReplicationOnly)
  {
    $this->verifyReplicationOnly = $verifyReplicationOnly;
  }
  
  public function getVerifyReplicationOnly()
  {
    return $this->verifyReplicationOnly;
  }
}


class_alias(SqlInstancesVerifyExternalSyncSettingsRequest::class, 'Google_Service_SQLAdmin_SqlInstancesVerifyExternalSyncSettingsRequest');

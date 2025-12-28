<?php


namespace Google\Service\Spanner;

class Backup extends \Google\Collection
{
  
  public const DATABASE_DIALECT_DATABASE_DIALECT_UNSPECIFIED = 'DATABASE_DIALECT_UNSPECIFIED';
  
  public const DATABASE_DIALECT_GOOGLE_STANDARD_SQL = 'GOOGLE_STANDARD_SQL';
  
  public const DATABASE_DIALECT_POSTGRESQL = 'POSTGRESQL';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_READY = 'READY';
  protected $collection_key = 'referencingDatabases';
  
  public $backupSchedules;
  
  public $createTime;
  
  public $database;
  
  public $databaseDialect;
  protected $encryptionInfoType = EncryptionInfo::class;
  protected $encryptionInfoDataType = '';
  protected $encryptionInformationType = EncryptionInfo::class;
  protected $encryptionInformationDataType = 'array';
  
  public $exclusiveSizeBytes;
  
  public $expireTime;
  
  public $freeableSizeBytes;
  
  public $incrementalBackupChainId;
  protected $instancePartitionsType = BackupInstancePartition::class;
  protected $instancePartitionsDataType = 'array';
  
  public $maxExpireTime;
  
  public $name;
  
  public $oldestVersionTime;
  
  public $referencingBackups;
  
  public $referencingDatabases;
  
  public $sizeBytes;
  
  public $state;
  
  public $versionTime;

  
  public function setBackupSchedules($backupSchedules)
  {
    $this->backupSchedules = $backupSchedules;
  }
  
  public function getBackupSchedules()
  {
    return $this->backupSchedules;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDatabase($database)
  {
    $this->database = $database;
  }
  
  public function getDatabase()
  {
    return $this->database;
  }
  
  public function setDatabaseDialect($databaseDialect)
  {
    $this->databaseDialect = $databaseDialect;
  }
  
  public function getDatabaseDialect()
  {
    return $this->databaseDialect;
  }
  
  public function setEncryptionInfo(EncryptionInfo $encryptionInfo)
  {
    $this->encryptionInfo = $encryptionInfo;
  }
  
  public function getEncryptionInfo()
  {
    return $this->encryptionInfo;
  }
  
  public function setEncryptionInformation($encryptionInformation)
  {
    $this->encryptionInformation = $encryptionInformation;
  }
  
  public function getEncryptionInformation()
  {
    return $this->encryptionInformation;
  }
  
  public function setExclusiveSizeBytes($exclusiveSizeBytes)
  {
    $this->exclusiveSizeBytes = $exclusiveSizeBytes;
  }
  
  public function getExclusiveSizeBytes()
  {
    return $this->exclusiveSizeBytes;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setFreeableSizeBytes($freeableSizeBytes)
  {
    $this->freeableSizeBytes = $freeableSizeBytes;
  }
  
  public function getFreeableSizeBytes()
  {
    return $this->freeableSizeBytes;
  }
  
  public function setIncrementalBackupChainId($incrementalBackupChainId)
  {
    $this->incrementalBackupChainId = $incrementalBackupChainId;
  }
  
  public function getIncrementalBackupChainId()
  {
    return $this->incrementalBackupChainId;
  }
  
  public function setInstancePartitions($instancePartitions)
  {
    $this->instancePartitions = $instancePartitions;
  }
  
  public function getInstancePartitions()
  {
    return $this->instancePartitions;
  }
  
  public function setMaxExpireTime($maxExpireTime)
  {
    $this->maxExpireTime = $maxExpireTime;
  }
  
  public function getMaxExpireTime()
  {
    return $this->maxExpireTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOldestVersionTime($oldestVersionTime)
  {
    $this->oldestVersionTime = $oldestVersionTime;
  }
  
  public function getOldestVersionTime()
  {
    return $this->oldestVersionTime;
  }
  
  public function setReferencingBackups($referencingBackups)
  {
    $this->referencingBackups = $referencingBackups;
  }
  
  public function getReferencingBackups()
  {
    return $this->referencingBackups;
  }
  
  public function setReferencingDatabases($referencingDatabases)
  {
    $this->referencingDatabases = $referencingDatabases;
  }
  
  public function getReferencingDatabases()
  {
    return $this->referencingDatabases;
  }
  
  public function setSizeBytes($sizeBytes)
  {
    $this->sizeBytes = $sizeBytes;
  }
  
  public function getSizeBytes()
  {
    return $this->sizeBytes;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setVersionTime($versionTime)
  {
    $this->versionTime = $versionTime;
  }
  
  public function getVersionTime()
  {
    return $this->versionTime;
  }
}


class_alias(Backup::class, 'Google_Service_Spanner_Backup');

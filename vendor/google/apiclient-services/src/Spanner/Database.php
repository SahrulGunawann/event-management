<?php


namespace Google\Service\Spanner;

class Database extends \Google\Collection
{
  
  public const DATABASE_DIALECT_DATABASE_DIALECT_UNSPECIFIED = 'DATABASE_DIALECT_UNSPECIFIED';
  
  public const DATABASE_DIALECT_GOOGLE_STANDARD_SQL = 'GOOGLE_STANDARD_SQL';
  
  public const DATABASE_DIALECT_POSTGRESQL = 'POSTGRESQL';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_READY = 'READY';
  
  public const STATE_READY_OPTIMIZING = 'READY_OPTIMIZING';
  protected $collection_key = 'encryptionInfo';
  
  public $createTime;
  
  public $databaseDialect;
  
  public $defaultLeader;
  
  public $earliestVersionTime;
  
  public $enableDropProtection;
  protected $encryptionConfigType = EncryptionConfig::class;
  protected $encryptionConfigDataType = '';
  protected $encryptionInfoType = EncryptionInfo::class;
  protected $encryptionInfoDataType = 'array';
  
  public $name;
  protected $quorumInfoType = QuorumInfo::class;
  protected $quorumInfoDataType = '';
  
  public $reconciling;
  protected $restoreInfoType = RestoreInfo::class;
  protected $restoreInfoDataType = '';
  
  public $state;
  
  public $versionRetentionPeriod;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDatabaseDialect($databaseDialect)
  {
    $this->databaseDialect = $databaseDialect;
  }
  
  public function getDatabaseDialect()
  {
    return $this->databaseDialect;
  }
  
  public function setDefaultLeader($defaultLeader)
  {
    $this->defaultLeader = $defaultLeader;
  }
  
  public function getDefaultLeader()
  {
    return $this->defaultLeader;
  }
  
  public function setEarliestVersionTime($earliestVersionTime)
  {
    $this->earliestVersionTime = $earliestVersionTime;
  }
  
  public function getEarliestVersionTime()
  {
    return $this->earliestVersionTime;
  }
  
  public function setEnableDropProtection($enableDropProtection)
  {
    $this->enableDropProtection = $enableDropProtection;
  }
  
  public function getEnableDropProtection()
  {
    return $this->enableDropProtection;
  }
  
  public function setEncryptionConfig(EncryptionConfig $encryptionConfig)
  {
    $this->encryptionConfig = $encryptionConfig;
  }
  
  public function getEncryptionConfig()
  {
    return $this->encryptionConfig;
  }
  
  public function setEncryptionInfo($encryptionInfo)
  {
    $this->encryptionInfo = $encryptionInfo;
  }
  
  public function getEncryptionInfo()
  {
    return $this->encryptionInfo;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setQuorumInfo(QuorumInfo $quorumInfo)
  {
    $this->quorumInfo = $quorumInfo;
  }
  
  public function getQuorumInfo()
  {
    return $this->quorumInfo;
  }
  
  public function setReconciling($reconciling)
  {
    $this->reconciling = $reconciling;
  }
  
  public function getReconciling()
  {
    return $this->reconciling;
  }
  
  public function setRestoreInfo(RestoreInfo $restoreInfo)
  {
    $this->restoreInfo = $restoreInfo;
  }
  
  public function getRestoreInfo()
  {
    return $this->restoreInfo;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setVersionRetentionPeriod($versionRetentionPeriod)
  {
    $this->versionRetentionPeriod = $versionRetentionPeriod;
  }
  
  public function getVersionRetentionPeriod()
  {
    return $this->versionRetentionPeriod;
  }
}


class_alias(Database::class, 'Google_Service_Spanner_Database');

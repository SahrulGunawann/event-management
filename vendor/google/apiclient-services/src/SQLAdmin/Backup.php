<?php


namespace Google\Service\SQLAdmin;

class Backup extends \Google\Model
{
  
  public const BACKUP_KIND_SQL_BACKUP_KIND_UNSPECIFIED = 'SQL_BACKUP_KIND_UNSPECIFIED';
  
  public const BACKUP_KIND_SNAPSHOT = 'SNAPSHOT';
  
  public const BACKUP_KIND_PHYSICAL = 'PHYSICAL';
  
  public const DATABASE_VERSION_SQL_DATABASE_VERSION_UNSPECIFIED = 'SQL_DATABASE_VERSION_UNSPECIFIED';
  
  public const DATABASE_VERSION_MYSQL_5_1 = 'MYSQL_5_1';
  
  public const DATABASE_VERSION_MYSQL_5_5 = 'MYSQL_5_5';
  
  public const DATABASE_VERSION_MYSQL_5_6 = 'MYSQL_5_6';
  
  public const DATABASE_VERSION_MYSQL_5_7 = 'MYSQL_5_7';
  
  public const DATABASE_VERSION_MYSQL_8_0 = 'MYSQL_8_0';
  
  public const DATABASE_VERSION_MYSQL_8_0_18 = 'MYSQL_8_0_18';
  
  public const DATABASE_VERSION_MYSQL_8_0_26 = 'MYSQL_8_0_26';
  
  public const DATABASE_VERSION_MYSQL_8_0_27 = 'MYSQL_8_0_27';
  
  public const DATABASE_VERSION_MYSQL_8_0_28 = 'MYSQL_8_0_28';
  
  public const DATABASE_VERSION_MYSQL_8_0_29 = 'MYSQL_8_0_29';
  
  public const DATABASE_VERSION_MYSQL_8_0_30 = 'MYSQL_8_0_30';
  
  public const DATABASE_VERSION_MYSQL_8_0_31 = 'MYSQL_8_0_31';
  
  public const DATABASE_VERSION_MYSQL_8_0_32 = 'MYSQL_8_0_32';
  
  public const DATABASE_VERSION_MYSQL_8_0_33 = 'MYSQL_8_0_33';
  
  public const DATABASE_VERSION_MYSQL_8_0_34 = 'MYSQL_8_0_34';
  
  public const DATABASE_VERSION_MYSQL_8_0_35 = 'MYSQL_8_0_35';
  
  public const DATABASE_VERSION_MYSQL_8_0_36 = 'MYSQL_8_0_36';
  
  public const DATABASE_VERSION_MYSQL_8_0_37 = 'MYSQL_8_0_37';
  
  public const DATABASE_VERSION_MYSQL_8_0_39 = 'MYSQL_8_0_39';
  
  public const DATABASE_VERSION_MYSQL_8_0_40 = 'MYSQL_8_0_40';
  
  public const DATABASE_VERSION_MYSQL_8_0_41 = 'MYSQL_8_0_41';
  
  public const DATABASE_VERSION_MYSQL_8_0_42 = 'MYSQL_8_0_42';
  
  public const DATABASE_VERSION_MYSQL_8_0_43 = 'MYSQL_8_0_43';
  
  public const DATABASE_VERSION_MYSQL_8_0_44 = 'MYSQL_8_0_44';
  
  public const DATABASE_VERSION_MYSQL_8_0_45 = 'MYSQL_8_0_45';
  
  public const DATABASE_VERSION_MYSQL_8_0_46 = 'MYSQL_8_0_46';
  
  public const DATABASE_VERSION_MYSQL_8_4 = 'MYSQL_8_4';
  
  public const DATABASE_VERSION_SQLSERVER_2017_STANDARD = 'SQLSERVER_2017_STANDARD';
  
  public const DATABASE_VERSION_SQLSERVER_2017_ENTERPRISE = 'SQLSERVER_2017_ENTERPRISE';
  
  public const DATABASE_VERSION_SQLSERVER_2017_EXPRESS = 'SQLSERVER_2017_EXPRESS';
  
  public const DATABASE_VERSION_SQLSERVER_2017_WEB = 'SQLSERVER_2017_WEB';
  
  public const DATABASE_VERSION_POSTGRES_9_6 = 'POSTGRES_9_6';
  
  public const DATABASE_VERSION_POSTGRES_10 = 'POSTGRES_10';
  
  public const DATABASE_VERSION_POSTGRES_11 = 'POSTGRES_11';
  
  public const DATABASE_VERSION_POSTGRES_12 = 'POSTGRES_12';
  
  public const DATABASE_VERSION_POSTGRES_13 = 'POSTGRES_13';
  
  public const DATABASE_VERSION_POSTGRES_14 = 'POSTGRES_14';
  
  public const DATABASE_VERSION_POSTGRES_15 = 'POSTGRES_15';
  
  public const DATABASE_VERSION_POSTGRES_16 = 'POSTGRES_16';
  
  public const DATABASE_VERSION_POSTGRES_17 = 'POSTGRES_17';
  
  public const DATABASE_VERSION_POSTGRES_18 = 'POSTGRES_18';
  
  public const DATABASE_VERSION_SQLSERVER_2019_STANDARD = 'SQLSERVER_2019_STANDARD';
  
  public const DATABASE_VERSION_SQLSERVER_2019_ENTERPRISE = 'SQLSERVER_2019_ENTERPRISE';
  
  public const DATABASE_VERSION_SQLSERVER_2019_EXPRESS = 'SQLSERVER_2019_EXPRESS';
  
  public const DATABASE_VERSION_SQLSERVER_2019_WEB = 'SQLSERVER_2019_WEB';
  
  public const DATABASE_VERSION_SQLSERVER_2022_STANDARD = 'SQLSERVER_2022_STANDARD';
  
  public const DATABASE_VERSION_SQLSERVER_2022_ENTERPRISE = 'SQLSERVER_2022_ENTERPRISE';
  
  public const DATABASE_VERSION_SQLSERVER_2022_EXPRESS = 'SQLSERVER_2022_EXPRESS';
  
  public const DATABASE_VERSION_SQLSERVER_2022_WEB = 'SQLSERVER_2022_WEB';
  
  public const STATE_SQL_BACKUP_STATE_UNSPECIFIED = 'SQL_BACKUP_STATE_UNSPECIFIED';
  
  public const STATE_ENQUEUED = 'ENQUEUED';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_SUCCESSFUL = 'SUCCESSFUL';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_DELETION_FAILED = 'DELETION_FAILED';
  
  public const TYPE_SQL_BACKUP_TYPE_UNSPECIFIED = 'SQL_BACKUP_TYPE_UNSPECIFIED';
  
  public const TYPE_AUTOMATED = 'AUTOMATED';
  
  public const TYPE_ON_DEMAND = 'ON_DEMAND';
  
  public const TYPE_FINAL = 'FINAL';
  protected $backupIntervalType = Interval::class;
  protected $backupIntervalDataType = '';
  
  public $backupKind;
  
  public $backupRun;
  
  public $databaseVersion;
  
  public $description;
  protected $errorType = OperationError::class;
  protected $errorDataType = '';
  
  public $expiryTime;
  
  public $instance;
  
  public $instanceDeletionTime;
  protected $instanceSettingsType = DatabaseInstance::class;
  protected $instanceSettingsDataType = '';
  
  public $kind;
  
  public $kmsKey;
  
  public $kmsKeyVersion;
  
  public $location;
  
  public $maxChargeableBytes;
  
  public $name;
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $selfLink;
  
  public $state;
  
  public $timeZone;
  
  public $ttlDays;
  
  public $type;

  
  public function setBackupInterval(Interval $backupInterval)
  {
    $this->backupInterval = $backupInterval;
  }
  
  public function getBackupInterval()
  {
    return $this->backupInterval;
  }
  
  public function setBackupKind($backupKind)
  {
    $this->backupKind = $backupKind;
  }
  
  public function getBackupKind()
  {
    return $this->backupKind;
  }
  
  public function setBackupRun($backupRun)
  {
    $this->backupRun = $backupRun;
  }
  
  public function getBackupRun()
  {
    return $this->backupRun;
  }
  
  public function setDatabaseVersion($databaseVersion)
  {
    $this->databaseVersion = $databaseVersion;
  }
  
  public function getDatabaseVersion()
  {
    return $this->databaseVersion;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setError(OperationError $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setExpiryTime($expiryTime)
  {
    $this->expiryTime = $expiryTime;
  }
  
  public function getExpiryTime()
  {
    return $this->expiryTime;
  }
  
  public function setInstance($instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setInstanceDeletionTime($instanceDeletionTime)
  {
    $this->instanceDeletionTime = $instanceDeletionTime;
  }
  
  public function getInstanceDeletionTime()
  {
    return $this->instanceDeletionTime;
  }
  
  public function setInstanceSettings(DatabaseInstance $instanceSettings)
  {
    $this->instanceSettings = $instanceSettings;
  }
  
  public function getInstanceSettings()
  {
    return $this->instanceSettings;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setKmsKey($kmsKey)
  {
    $this->kmsKey = $kmsKey;
  }
  
  public function getKmsKey()
  {
    return $this->kmsKey;
  }
  
  public function setKmsKeyVersion($kmsKeyVersion)
  {
    $this->kmsKeyVersion = $kmsKeyVersion;
  }
  
  public function getKmsKeyVersion()
  {
    return $this->kmsKeyVersion;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setMaxChargeableBytes($maxChargeableBytes)
  {
    $this->maxChargeableBytes = $maxChargeableBytes;
  }
  
  public function getMaxChargeableBytes()
  {
    return $this->maxChargeableBytes;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
  
  public function setTtlDays($ttlDays)
  {
    $this->ttlDays = $ttlDays;
  }
  
  public function getTtlDays()
  {
    return $this->ttlDays;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(Backup::class, 'Google_Service_SQLAdmin_Backup');

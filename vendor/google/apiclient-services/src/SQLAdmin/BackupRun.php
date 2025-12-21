<?php


namespace Google\Service\SQLAdmin;

class BackupRun extends \Google\Model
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
  
  public const STATUS_SQL_BACKUP_RUN_STATUS_UNSPECIFIED = 'SQL_BACKUP_RUN_STATUS_UNSPECIFIED';
  
  public const STATUS_ENQUEUED = 'ENQUEUED';
  
  public const STATUS_OVERDUE = 'OVERDUE';
  
  public const STATUS_RUNNING = 'RUNNING';
  
  public const STATUS_FAILED = 'FAILED';
  
  public const STATUS_SUCCESSFUL = 'SUCCESSFUL';
  
  public const STATUS_SKIPPED = 'SKIPPED';
  
  public const STATUS_DELETION_PENDING = 'DELETION_PENDING';
  
  public const STATUS_DELETION_FAILED = 'DELETION_FAILED';
  
  public const STATUS_DELETED = 'DELETED';
  
  public const TYPE_SQL_BACKUP_RUN_TYPE_UNSPECIFIED = 'SQL_BACKUP_RUN_TYPE_UNSPECIFIED';
  
  public const TYPE_AUTOMATED = 'AUTOMATED';
  
  public const TYPE_ON_DEMAND = 'ON_DEMAND';
  
  public $backupKind;
  
  public $databaseVersion;
  
  public $description;
  protected $diskEncryptionConfigurationType = DiskEncryptionConfiguration::class;
  protected $diskEncryptionConfigurationDataType = '';
  protected $diskEncryptionStatusType = DiskEncryptionStatus::class;
  protected $diskEncryptionStatusDataType = '';
  
  public $endTime;
  
  public $enqueuedTime;
  protected $errorType = OperationError::class;
  protected $errorDataType = '';
  
  public $id;
  
  public $instance;
  
  public $kind;
  
  public $location;
  
  public $maxChargeableBytes;
  
  public $selfLink;
  
  public $startTime;
  
  public $status;
  
  public $timeZone;
  
  public $type;
  
  public $windowStartTime;

  
  public function setBackupKind($backupKind)
  {
    $this->backupKind = $backupKind;
  }
  
  public function getBackupKind()
  {
    return $this->backupKind;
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
  
  public function setDiskEncryptionConfiguration(DiskEncryptionConfiguration $diskEncryptionConfiguration)
  {
    $this->diskEncryptionConfiguration = $diskEncryptionConfiguration;
  }
  
  public function getDiskEncryptionConfiguration()
  {
    return $this->diskEncryptionConfiguration;
  }
  
  public function setDiskEncryptionStatus(DiskEncryptionStatus $diskEncryptionStatus)
  {
    $this->diskEncryptionStatus = $diskEncryptionStatus;
  }
  
  public function getDiskEncryptionStatus()
  {
    return $this->diskEncryptionStatus;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setEnqueuedTime($enqueuedTime)
  {
    $this->enqueuedTime = $enqueuedTime;
  }
  
  public function getEnqueuedTime()
  {
    return $this->enqueuedTime;
  }
  
  public function setError(OperationError $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInstance($instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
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
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setWindowStartTime($windowStartTime)
  {
    $this->windowStartTime = $windowStartTime;
  }
  
  public function getWindowStartTime()
  {
    return $this->windowStartTime;
  }
}


class_alias(BackupRun::class, 'Google_Service_SQLAdmin_BackupRun');

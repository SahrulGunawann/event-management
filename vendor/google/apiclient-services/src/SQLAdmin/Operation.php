<?php


namespace Google\Service\SQLAdmin;

class Operation extends \Google\Model
{
  
  public const OPERATION_TYPE_SQL_OPERATION_TYPE_UNSPECIFIED = 'SQL_OPERATION_TYPE_UNSPECIFIED';
  
  public const OPERATION_TYPE_IMPORT = 'IMPORT';
  
  public const OPERATION_TYPE_EXPORT = 'EXPORT';
  
  public const OPERATION_TYPE_CREATE = 'CREATE';
  
  public const OPERATION_TYPE_UPDATE = 'UPDATE';
  
  public const OPERATION_TYPE_DELETE = 'DELETE';
  
  public const OPERATION_TYPE_RESTART = 'RESTART';
  
  public const OPERATION_TYPE_BACKUP = 'BACKUP';
  
  public const OPERATION_TYPE_SNAPSHOT = 'SNAPSHOT';
  
  public const OPERATION_TYPE_BACKUP_VOLUME = 'BACKUP_VOLUME';
  
  public const OPERATION_TYPE_DELETE_VOLUME = 'DELETE_VOLUME';
  
  public const OPERATION_TYPE_RESTORE_VOLUME = 'RESTORE_VOLUME';
  
  public const OPERATION_TYPE_INJECT_USER = 'INJECT_USER';
  
  public const OPERATION_TYPE_CLONE = 'CLONE';
  
  public const OPERATION_TYPE_STOP_REPLICA = 'STOP_REPLICA';
  
  public const OPERATION_TYPE_START_REPLICA = 'START_REPLICA';
  
  public const OPERATION_TYPE_PROMOTE_REPLICA = 'PROMOTE_REPLICA';
  
  public const OPERATION_TYPE_CREATE_REPLICA = 'CREATE_REPLICA';
  
  public const OPERATION_TYPE_CREATE_USER = 'CREATE_USER';
  
  public const OPERATION_TYPE_DELETE_USER = 'DELETE_USER';
  
  public const OPERATION_TYPE_UPDATE_USER = 'UPDATE_USER';
  
  public const OPERATION_TYPE_CREATE_DATABASE = 'CREATE_DATABASE';
  
  public const OPERATION_TYPE_DELETE_DATABASE = 'DELETE_DATABASE';
  
  public const OPERATION_TYPE_UPDATE_DATABASE = 'UPDATE_DATABASE';
  
  public const OPERATION_TYPE_FAILOVER = 'FAILOVER';
  
  public const OPERATION_TYPE_DELETE_BACKUP = 'DELETE_BACKUP';
  public const OPERATION_TYPE_RECREATE_REPLICA = 'RECREATE_REPLICA';
  
  public const OPERATION_TYPE_TRUNCATE_LOG = 'TRUNCATE_LOG';
  
  public const OPERATION_TYPE_DEMOTE_MASTER = 'DEMOTE_MASTER';
  
  public const OPERATION_TYPE_MAINTENANCE = 'MAINTENANCE';
  
  public const OPERATION_TYPE_ENABLE_PRIVATE_IP = 'ENABLE_PRIVATE_IP';
  
  public const OPERATION_TYPE_DEFER_MAINTENANCE = 'DEFER_MAINTENANCE';
  
  public const OPERATION_TYPE_CREATE_CLONE = 'CREATE_CLONE';
  
  public const OPERATION_TYPE_RESCHEDULE_MAINTENANCE = 'RESCHEDULE_MAINTENANCE';
  
  public const OPERATION_TYPE_START_EXTERNAL_SYNC = 'START_EXTERNAL_SYNC';
  
  public const OPERATION_TYPE_LOG_CLEANUP = 'LOG_CLEANUP';
  
  public const OPERATION_TYPE_AUTO_RESTART = 'AUTO_RESTART';
  
  public const OPERATION_TYPE_REENCRYPT = 'REENCRYPT';
  
  public const OPERATION_TYPE_SWITCHOVER = 'SWITCHOVER';
  
  public const OPERATION_TYPE_UPDATE_BACKUP = 'UPDATE_BACKUP';
  
  public const OPERATION_TYPE_ACQUIRE_SSRS_LEASE = 'ACQUIRE_SSRS_LEASE';
  
  public const OPERATION_TYPE_RELEASE_SSRS_LEASE = 'RELEASE_SSRS_LEASE';
  
  public const OPERATION_TYPE_RECONFIGURE_OLD_PRIMARY = 'RECONFIGURE_OLD_PRIMARY';
  
  public const OPERATION_TYPE_CLUSTER_MAINTENANCE = 'CLUSTER_MAINTENANCE';
  
  public const OPERATION_TYPE_SELF_SERVICE_MAINTENANCE = 'SELF_SERVICE_MAINTENANCE';
  
  public const OPERATION_TYPE_SWITCHOVER_TO_REPLICA = 'SWITCHOVER_TO_REPLICA';
  
  public const OPERATION_TYPE_MAJOR_VERSION_UPGRADE = 'MAJOR_VERSION_UPGRADE';
  
  public const OPERATION_TYPE_ADVANCED_BACKUP = 'ADVANCED_BACKUP';
  
  public const OPERATION_TYPE_MANAGE_BACKUP = 'MANAGE_BACKUP';
  
  public const OPERATION_TYPE_ENHANCED_BACKUP = 'ENHANCED_BACKUP';
  
  public const OPERATION_TYPE_REPAIR_READ_POOL = 'REPAIR_READ_POOL';
  
  public const OPERATION_TYPE_CREATE_READ_POOL = 'CREATE_READ_POOL';
  
  public const STATUS_SQL_OPERATION_STATUS_UNSPECIFIED = 'SQL_OPERATION_STATUS_UNSPECIFIED';
  
  public const STATUS_PENDING = 'PENDING';
  
  public const STATUS_RUNNING = 'RUNNING';
  
  public const STATUS_DONE = 'DONE';
  protected $acquireSsrsLeaseContextType = AcquireSsrsLeaseContext::class;
  protected $acquireSsrsLeaseContextDataType = '';
  protected $apiWarningType = ApiWarning::class;
  protected $apiWarningDataType = '';
  protected $backupContextType = BackupContext::class;
  protected $backupContextDataType = '';
  
  public $endTime;
  protected $errorType = OperationErrors::class;
  protected $errorDataType = '';
  protected $exportContextType = ExportContext::class;
  protected $exportContextDataType = '';
  protected $importContextType = ImportContext::class;
  protected $importContextDataType = '';
  
  public $insertTime;
  
  public $kind;
  
  public $name;
  
  public $operationType;
  protected $preCheckMajorVersionUpgradeContextType = PreCheckMajorVersionUpgradeContext::class;
  protected $preCheckMajorVersionUpgradeContextDataType = '';
  
  public $selfLink;
  
  public $startTime;
  
  public $status;
  protected $subOperationTypeType = SqlSubOperationType::class;
  protected $subOperationTypeDataType = '';
  
  public $targetId;
  
  public $targetLink;
  
  public $targetProject;
  
  public $user;

  
  public function setAcquireSsrsLeaseContext(AcquireSsrsLeaseContext $acquireSsrsLeaseContext)
  {
    $this->acquireSsrsLeaseContext = $acquireSsrsLeaseContext;
  }
  
  public function getAcquireSsrsLeaseContext()
  {
    return $this->acquireSsrsLeaseContext;
  }
  
  public function setApiWarning(ApiWarning $apiWarning)
  {
    $this->apiWarning = $apiWarning;
  }
  
  public function getApiWarning()
  {
    return $this->apiWarning;
  }
  
  public function setBackupContext(BackupContext $backupContext)
  {
    $this->backupContext = $backupContext;
  }
  
  public function getBackupContext()
  {
    return $this->backupContext;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setError(OperationErrors $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setExportContext(ExportContext $exportContext)
  {
    $this->exportContext = $exportContext;
  }
  
  public function getExportContext()
  {
    return $this->exportContext;
  }
  
  public function setImportContext(ImportContext $importContext)
  {
    $this->importContext = $importContext;
  }
  
  public function getImportContext()
  {
    return $this->importContext;
  }
  
  public function setInsertTime($insertTime)
  {
    $this->insertTime = $insertTime;
  }
  
  public function getInsertTime()
  {
    return $this->insertTime;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOperationType($operationType)
  {
    $this->operationType = $operationType;
  }
  
  public function getOperationType()
  {
    return $this->operationType;
  }
  
  public function setPreCheckMajorVersionUpgradeContext(PreCheckMajorVersionUpgradeContext $preCheckMajorVersionUpgradeContext)
  {
    $this->preCheckMajorVersionUpgradeContext = $preCheckMajorVersionUpgradeContext;
  }
  
  public function getPreCheckMajorVersionUpgradeContext()
  {
    return $this->preCheckMajorVersionUpgradeContext;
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
  
  public function setSubOperationType(SqlSubOperationType $subOperationType)
  {
    $this->subOperationType = $subOperationType;
  }
  
  public function getSubOperationType()
  {
    return $this->subOperationType;
  }
  
  public function setTargetId($targetId)
  {
    $this->targetId = $targetId;
  }
  
  public function getTargetId()
  {
    return $this->targetId;
  }
  
  public function setTargetLink($targetLink)
  {
    $this->targetLink = $targetLink;
  }
  
  public function getTargetLink()
  {
    return $this->targetLink;
  }
  
  public function setTargetProject($targetProject)
  {
    $this->targetProject = $targetProject;
  }
  
  public function getTargetProject()
  {
    return $this->targetProject;
  }
  
  public function setUser($user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
}


class_alias(Operation::class, 'Google_Service_SQLAdmin_Operation');

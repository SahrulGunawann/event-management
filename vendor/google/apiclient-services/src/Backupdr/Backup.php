<?php


namespace Google\Service\Backupdr;

class Backup extends \Google\Collection
{
  
  public const BACKUP_RETENTION_INHERITANCE_BACKUP_RETENTION_INHERITANCE_UNSPECIFIED = 'BACKUP_RETENTION_INHERITANCE_UNSPECIFIED';
  
  public const BACKUP_RETENTION_INHERITANCE_INHERIT_VAULT_RETENTION = 'INHERIT_VAULT_RETENTION';
  
  public const BACKUP_RETENTION_INHERITANCE_MATCH_BACKUP_EXPIRE_TIME = 'MATCH_BACKUP_EXPIRE_TIME';
  
  public const BACKUP_TYPE_BACKUP_TYPE_UNSPECIFIED = 'BACKUP_TYPE_UNSPECIFIED';
  
  public const BACKUP_TYPE_SCHEDULED = 'SCHEDULED';
  
  public const BACKUP_TYPE_ON_DEMAND = 'ON_DEMAND';
  
  public const BACKUP_TYPE_ON_DEMAND_OPERATIONAL = 'ON_DEMAND_OPERATIONAL';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_ERROR = 'ERROR';
  
  public const STATE_UPLOADING = 'UPLOADING';
  protected $collection_key = 'serviceLocks';
  protected $alloyDbBackupPropertiesType = AlloyDbClusterBackupProperties::class;
  protected $alloyDbBackupPropertiesDataType = '';
  protected $backupApplianceBackupPropertiesType = BackupApplianceBackupProperties::class;
  protected $backupApplianceBackupPropertiesDataType = '';
  protected $backupApplianceLocksType = BackupLock::class;
  protected $backupApplianceLocksDataType = 'array';
  
  public $backupRetentionInheritance;
  
  public $backupType;
  protected $cloudSqlInstanceBackupPropertiesType = CloudSqlInstanceBackupProperties::class;
  protected $cloudSqlInstanceBackupPropertiesDataType = '';
  protected $computeInstanceBackupPropertiesType = ComputeInstanceBackupProperties::class;
  protected $computeInstanceBackupPropertiesDataType = '';
  
  public $consistencyTime;
  
  public $createTime;
  
  public $description;
  protected $diskBackupPropertiesType = DiskBackupProperties::class;
  protected $diskBackupPropertiesDataType = '';
  
  public $enforcedRetentionEndTime;
  
  public $etag;
  
  public $expireTime;
  protected $gcpBackupPlanInfoType = GCPBackupPlanInfo::class;
  protected $gcpBackupPlanInfoDataType = '';
  protected $gcpResourceType = BackupGcpResource::class;
  protected $gcpResourceDataType = '';
  
  public $kmsKeyVersions;
  
  public $labels;
  
  public $name;
  
  public $resourceSizeBytes;
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  protected $serviceLocksType = BackupLock::class;
  protected $serviceLocksDataType = 'array';
  
  public $state;
  
  public $updateTime;

  
  public function setAlloyDbBackupProperties(AlloyDbClusterBackupProperties $alloyDbBackupProperties)
  {
    $this->alloyDbBackupProperties = $alloyDbBackupProperties;
  }
  
  public function getAlloyDbBackupProperties()
  {
    return $this->alloyDbBackupProperties;
  }
  
  public function setBackupApplianceBackupProperties(BackupApplianceBackupProperties $backupApplianceBackupProperties)
  {
    $this->backupApplianceBackupProperties = $backupApplianceBackupProperties;
  }
  
  public function getBackupApplianceBackupProperties()
  {
    return $this->backupApplianceBackupProperties;
  }
  
  public function setBackupApplianceLocks($backupApplianceLocks)
  {
    $this->backupApplianceLocks = $backupApplianceLocks;
  }
  
  public function getBackupApplianceLocks()
  {
    return $this->backupApplianceLocks;
  }
  
  public function setBackupRetentionInheritance($backupRetentionInheritance)
  {
    $this->backupRetentionInheritance = $backupRetentionInheritance;
  }
  
  public function getBackupRetentionInheritance()
  {
    return $this->backupRetentionInheritance;
  }
  
  public function setBackupType($backupType)
  {
    $this->backupType = $backupType;
  }
  
  public function getBackupType()
  {
    return $this->backupType;
  }
  
  public function setCloudSqlInstanceBackupProperties(CloudSqlInstanceBackupProperties $cloudSqlInstanceBackupProperties)
  {
    $this->cloudSqlInstanceBackupProperties = $cloudSqlInstanceBackupProperties;
  }
  
  public function getCloudSqlInstanceBackupProperties()
  {
    return $this->cloudSqlInstanceBackupProperties;
  }
  
  public function setComputeInstanceBackupProperties(ComputeInstanceBackupProperties $computeInstanceBackupProperties)
  {
    $this->computeInstanceBackupProperties = $computeInstanceBackupProperties;
  }
  
  public function getComputeInstanceBackupProperties()
  {
    return $this->computeInstanceBackupProperties;
  }
  
  public function setConsistencyTime($consistencyTime)
  {
    $this->consistencyTime = $consistencyTime;
  }
  
  public function getConsistencyTime()
  {
    return $this->consistencyTime;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDiskBackupProperties(DiskBackupProperties $diskBackupProperties)
  {
    $this->diskBackupProperties = $diskBackupProperties;
  }
  
  public function getDiskBackupProperties()
  {
    return $this->diskBackupProperties;
  }
  
  public function setEnforcedRetentionEndTime($enforcedRetentionEndTime)
  {
    $this->enforcedRetentionEndTime = $enforcedRetentionEndTime;
  }
  
  public function getEnforcedRetentionEndTime()
  {
    return $this->enforcedRetentionEndTime;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setGcpBackupPlanInfo(GCPBackupPlanInfo $gcpBackupPlanInfo)
  {
    $this->gcpBackupPlanInfo = $gcpBackupPlanInfo;
  }
  
  public function getGcpBackupPlanInfo()
  {
    return $this->gcpBackupPlanInfo;
  }
  
  public function setGcpResource(BackupGcpResource $gcpResource)
  {
    $this->gcpResource = $gcpResource;
  }
  
  public function getGcpResource()
  {
    return $this->gcpResource;
  }
  
  public function setKmsKeyVersions($kmsKeyVersions)
  {
    $this->kmsKeyVersions = $kmsKeyVersions;
  }
  
  public function getKmsKeyVersions()
  {
    return $this->kmsKeyVersions;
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
  
  public function setResourceSizeBytes($resourceSizeBytes)
  {
    $this->resourceSizeBytes = $resourceSizeBytes;
  }
  
  public function getResourceSizeBytes()
  {
    return $this->resourceSizeBytes;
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
  
  public function setServiceLocks($serviceLocks)
  {
    $this->serviceLocks = $serviceLocks;
  }
  
  public function getServiceLocks()
  {
    return $this->serviceLocks;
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


class_alias(Backup::class, 'Google_Service_Backupdr_Backup');

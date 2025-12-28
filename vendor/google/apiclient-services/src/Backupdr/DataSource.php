<?php


namespace Google\Service\Backupdr;

class DataSource extends \Google\Model
{
  
  public const CONFIG_STATE_BACKUP_CONFIG_STATE_UNSPECIFIED = 'BACKUP_CONFIG_STATE_UNSPECIFIED';
  
  public const CONFIG_STATE_ACTIVE = 'ACTIVE';
  
  public const CONFIG_STATE_PASSIVE = 'PASSIVE';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_ERROR = 'ERROR';
  
  public $backupBlockedByVaultAccessRestriction;
  protected $backupConfigInfoType = BackupConfigInfo::class;
  protected $backupConfigInfoDataType = '';
  
  public $backupCount;
  
  public $configState;
  
  public $createTime;
  protected $dataSourceBackupApplianceApplicationType = DataSourceBackupApplianceApplication::class;
  protected $dataSourceBackupApplianceApplicationDataType = '';
  protected $dataSourceGcpResourceType = DataSourceGcpResource::class;
  protected $dataSourceGcpResourceDataType = '';
  
  public $etag;
  
  public $labels;
  
  public $name;
  
  public $state;
  
  public $totalStoredBytes;
  
  public $updateTime;

  
  public function setBackupBlockedByVaultAccessRestriction($backupBlockedByVaultAccessRestriction)
  {
    $this->backupBlockedByVaultAccessRestriction = $backupBlockedByVaultAccessRestriction;
  }
  
  public function getBackupBlockedByVaultAccessRestriction()
  {
    return $this->backupBlockedByVaultAccessRestriction;
  }
  
  public function setBackupConfigInfo(BackupConfigInfo $backupConfigInfo)
  {
    $this->backupConfigInfo = $backupConfigInfo;
  }
  
  public function getBackupConfigInfo()
  {
    return $this->backupConfigInfo;
  }
  
  public function setBackupCount($backupCount)
  {
    $this->backupCount = $backupCount;
  }
  
  public function getBackupCount()
  {
    return $this->backupCount;
  }
  
  public function setConfigState($configState)
  {
    $this->configState = $configState;
  }
  
  public function getConfigState()
  {
    return $this->configState;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDataSourceBackupApplianceApplication(DataSourceBackupApplianceApplication $dataSourceBackupApplianceApplication)
  {
    $this->dataSourceBackupApplianceApplication = $dataSourceBackupApplianceApplication;
  }
  
  public function getDataSourceBackupApplianceApplication()
  {
    return $this->dataSourceBackupApplianceApplication;
  }
  
  public function setDataSourceGcpResource(DataSourceGcpResource $dataSourceGcpResource)
  {
    $this->dataSourceGcpResource = $dataSourceGcpResource;
  }
  
  public function getDataSourceGcpResource()
  {
    return $this->dataSourceGcpResource;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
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
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTotalStoredBytes($totalStoredBytes)
  {
    $this->totalStoredBytes = $totalStoredBytes;
  }
  
  public function getTotalStoredBytes()
  {
    return $this->totalStoredBytes;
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


class_alias(DataSource::class, 'Google_Service_Backupdr_DataSource');

<?php


namespace Google\Service\Backupdr;

class DataSourceReference extends \Google\Model
{
  
  public const DATA_SOURCE_BACKUP_CONFIG_STATE_BACKUP_CONFIG_STATE_UNSPECIFIED = 'BACKUP_CONFIG_STATE_UNSPECIFIED';
  
  public const DATA_SOURCE_BACKUP_CONFIG_STATE_ACTIVE = 'ACTIVE';
  
  public const DATA_SOURCE_BACKUP_CONFIG_STATE_PASSIVE = 'PASSIVE';
  
  public $createTime;
  
  public $dataSource;
  protected $dataSourceBackupConfigInfoType = DataSourceBackupConfigInfo::class;
  protected $dataSourceBackupConfigInfoDataType = '';
  
  public $dataSourceBackupConfigState;
  
  public $dataSourceBackupCount;
  protected $dataSourceGcpResourceInfoType = DataSourceGcpResourceInfo::class;
  protected $dataSourceGcpResourceInfoDataType = '';
  
  public $name;
  
  public $totalStoredBytes;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDataSource($dataSource)
  {
    $this->dataSource = $dataSource;
  }
  
  public function getDataSource()
  {
    return $this->dataSource;
  }
  
  public function setDataSourceBackupConfigInfo(DataSourceBackupConfigInfo $dataSourceBackupConfigInfo)
  {
    $this->dataSourceBackupConfigInfo = $dataSourceBackupConfigInfo;
  }
  
  public function getDataSourceBackupConfigInfo()
  {
    return $this->dataSourceBackupConfigInfo;
  }
  
  public function setDataSourceBackupConfigState($dataSourceBackupConfigState)
  {
    $this->dataSourceBackupConfigState = $dataSourceBackupConfigState;
  }
  
  public function getDataSourceBackupConfigState()
  {
    return $this->dataSourceBackupConfigState;
  }
  
  public function setDataSourceBackupCount($dataSourceBackupCount)
  {
    $this->dataSourceBackupCount = $dataSourceBackupCount;
  }
  
  public function getDataSourceBackupCount()
  {
    return $this->dataSourceBackupCount;
  }
  
  public function setDataSourceGcpResourceInfo(DataSourceGcpResourceInfo $dataSourceGcpResourceInfo)
  {
    $this->dataSourceGcpResourceInfo = $dataSourceGcpResourceInfo;
  }
  
  public function getDataSourceGcpResourceInfo()
  {
    return $this->dataSourceGcpResourceInfo;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTotalStoredBytes($totalStoredBytes)
  {
    $this->totalStoredBytes = $totalStoredBytes;
  }
  
  public function getTotalStoredBytes()
  {
    return $this->totalStoredBytes;
  }
}


class_alias(DataSourceReference::class, 'Google_Service_Backupdr_DataSourceReference');

<?php


namespace Google\Service\DataprocMetastore;

class GoogleCloudMetastoreV2Service extends \Google\Collection
{
  protected $collection_key = 'endpoints';
  
  public $createTime;
  protected $encryptionConfigType = GoogleCloudMetastoreV2EncryptionConfig::class;
  protected $encryptionConfigDataType = '';
  protected $endpointsType = GoogleCloudMetastoreV2Endpoint::class;
  protected $endpointsDataType = 'array';
  protected $hiveMetastoreConfigType = GoogleCloudMetastoreV2HiveMetastoreConfig::class;
  protected $hiveMetastoreConfigDataType = '';
  
  public $labels;
  protected $metadataIntegrationType = GoogleCloudMetastoreV2MetadataIntegration::class;
  protected $metadataIntegrationDataType = '';
  
  public $name;
  protected $scalingConfigType = GoogleCloudMetastoreV2ScalingConfig::class;
  protected $scalingConfigDataType = '';
  protected $scheduledBackupType = GoogleCloudMetastoreV2ScheduledBackup::class;
  protected $scheduledBackupDataType = '';
  
  public $state;
  
  public $stateMessage;
  
  public $uid;
  
  public $updateTime;
  
  public $warehouseGcsUri;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEncryptionConfig(GoogleCloudMetastoreV2EncryptionConfig $encryptionConfig)
  {
    $this->encryptionConfig = $encryptionConfig;
  }
  
  public function getEncryptionConfig()
  {
    return $this->encryptionConfig;
  }
  
  public function setEndpoints($endpoints)
  {
    $this->endpoints = $endpoints;
  }
  
  public function getEndpoints()
  {
    return $this->endpoints;
  }
  
  public function setHiveMetastoreConfig(GoogleCloudMetastoreV2HiveMetastoreConfig $hiveMetastoreConfig)
  {
    $this->hiveMetastoreConfig = $hiveMetastoreConfig;
  }
  
  public function getHiveMetastoreConfig()
  {
    return $this->hiveMetastoreConfig;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMetadataIntegration(GoogleCloudMetastoreV2MetadataIntegration $metadataIntegration)
  {
    $this->metadataIntegration = $metadataIntegration;
  }
  
  public function getMetadataIntegration()
  {
    return $this->metadataIntegration;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setScalingConfig(GoogleCloudMetastoreV2ScalingConfig $scalingConfig)
  {
    $this->scalingConfig = $scalingConfig;
  }
  
  public function getScalingConfig()
  {
    return $this->scalingConfig;
  }
  
  public function setScheduledBackup(GoogleCloudMetastoreV2ScheduledBackup $scheduledBackup)
  {
    $this->scheduledBackup = $scheduledBackup;
  }
  
  public function getScheduledBackup()
  {
    return $this->scheduledBackup;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateMessage($stateMessage)
  {
    $this->stateMessage = $stateMessage;
  }
  
  public function getStateMessage()
  {
    return $this->stateMessage;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setWarehouseGcsUri($warehouseGcsUri)
  {
    $this->warehouseGcsUri = $warehouseGcsUri;
  }
  
  public function getWarehouseGcsUri()
  {
    return $this->warehouseGcsUri;
  }
}


class_alias(GoogleCloudMetastoreV2Service::class, 'Google_Service_DataprocMetastore_GoogleCloudMetastoreV2Service');

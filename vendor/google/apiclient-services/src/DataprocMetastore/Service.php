<?php


namespace Google\Service\DataprocMetastore;

class Service extends \Google\Model
{
  
  public $artifactGcsUri;
  
  public $createTime;
  
  public $databaseType;
  
  public $deletionProtection;
  protected $encryptionConfigType = EncryptionConfig::class;
  protected $encryptionConfigDataType = '';
  
  public $endpointUri;
  protected $hiveMetastoreConfigType = HiveMetastoreConfig::class;
  protected $hiveMetastoreConfigDataType = '';
  
  public $labels;
  protected $maintenanceWindowType = MaintenanceWindow::class;
  protected $maintenanceWindowDataType = '';
  protected $metadataIntegrationType = MetadataIntegration::class;
  protected $metadataIntegrationDataType = '';
  protected $metadataManagementActivityType = MetadataManagementActivity::class;
  protected $metadataManagementActivityDataType = '';
  
  public $name;
  
  public $network;
  protected $networkConfigType = NetworkConfig::class;
  protected $networkConfigDataType = '';
  
  public $port;
  
  public $releaseChannel;
  protected $scalingConfigType = ScalingConfig::class;
  protected $scalingConfigDataType = '';
  protected $scheduledBackupType = ScheduledBackup::class;
  protected $scheduledBackupDataType = '';
  
  public $state;
  
  public $stateMessage;
  protected $telemetryConfigType = TelemetryConfig::class;
  protected $telemetryConfigDataType = '';
  
  public $tier;
  
  public $uid;
  
  public $updateTime;

  
  public function setArtifactGcsUri($artifactGcsUri)
  {
    $this->artifactGcsUri = $artifactGcsUri;
  }
  
  public function getArtifactGcsUri()
  {
    return $this->artifactGcsUri;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDatabaseType($databaseType)
  {
    $this->databaseType = $databaseType;
  }
  
  public function getDatabaseType()
  {
    return $this->databaseType;
  }
  
  public function setDeletionProtection($deletionProtection)
  {
    $this->deletionProtection = $deletionProtection;
  }
  
  public function getDeletionProtection()
  {
    return $this->deletionProtection;
  }
  
  public function setEncryptionConfig(EncryptionConfig $encryptionConfig)
  {
    $this->encryptionConfig = $encryptionConfig;
  }
  
  public function getEncryptionConfig()
  {
    return $this->encryptionConfig;
  }
  
  public function setEndpointUri($endpointUri)
  {
    $this->endpointUri = $endpointUri;
  }
  
  public function getEndpointUri()
  {
    return $this->endpointUri;
  }
  
  public function setHiveMetastoreConfig(HiveMetastoreConfig $hiveMetastoreConfig)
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
  
  public function setMaintenanceWindow(MaintenanceWindow $maintenanceWindow)
  {
    $this->maintenanceWindow = $maintenanceWindow;
  }
  
  public function getMaintenanceWindow()
  {
    return $this->maintenanceWindow;
  }
  
  public function setMetadataIntegration(MetadataIntegration $metadataIntegration)
  {
    $this->metadataIntegration = $metadataIntegration;
  }
  
  public function getMetadataIntegration()
  {
    return $this->metadataIntegration;
  }
  
  public function setMetadataManagementActivity(MetadataManagementActivity $metadataManagementActivity)
  {
    $this->metadataManagementActivity = $metadataManagementActivity;
  }
  
  public function getMetadataManagementActivity()
  {
    return $this->metadataManagementActivity;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setNetworkConfig(NetworkConfig $networkConfig)
  {
    $this->networkConfig = $networkConfig;
  }
  
  public function getNetworkConfig()
  {
    return $this->networkConfig;
  }
  
  public function setPort($port)
  {
    $this->port = $port;
  }
  
  public function getPort()
  {
    return $this->port;
  }
  
  public function setReleaseChannel($releaseChannel)
  {
    $this->releaseChannel = $releaseChannel;
  }
  
  public function getReleaseChannel()
  {
    return $this->releaseChannel;
  }
  
  public function setScalingConfig(ScalingConfig $scalingConfig)
  {
    $this->scalingConfig = $scalingConfig;
  }
  
  public function getScalingConfig()
  {
    return $this->scalingConfig;
  }
  
  public function setScheduledBackup(ScheduledBackup $scheduledBackup)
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
  
  public function setTelemetryConfig(TelemetryConfig $telemetryConfig)
  {
    $this->telemetryConfig = $telemetryConfig;
  }
  
  public function getTelemetryConfig()
  {
    return $this->telemetryConfig;
  }
  
  public function setTier($tier)
  {
    $this->tier = $tier;
  }
  
  public function getTier()
  {
    return $this->tier;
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
}


class_alias(Service::class, 'Google_Service_DataprocMetastore_Service');

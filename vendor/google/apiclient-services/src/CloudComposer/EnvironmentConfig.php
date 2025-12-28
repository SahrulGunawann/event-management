<?php


namespace Google\Service\CloudComposer;

class EnvironmentConfig extends \Google\Model
{
  
  public const ENVIRONMENT_SIZE_ENVIRONMENT_SIZE_UNSPECIFIED = 'ENVIRONMENT_SIZE_UNSPECIFIED';
  
  public const ENVIRONMENT_SIZE_ENVIRONMENT_SIZE_SMALL = 'ENVIRONMENT_SIZE_SMALL';
  
  public const ENVIRONMENT_SIZE_ENVIRONMENT_SIZE_MEDIUM = 'ENVIRONMENT_SIZE_MEDIUM';
  
  public const ENVIRONMENT_SIZE_ENVIRONMENT_SIZE_LARGE = 'ENVIRONMENT_SIZE_LARGE';
  
  public const ENVIRONMENT_SIZE_ENVIRONMENT_SIZE_EXTRA_LARGE = 'ENVIRONMENT_SIZE_EXTRA_LARGE';
  
  public const RESILIENCE_MODE_RESILIENCE_MODE_UNSPECIFIED = 'RESILIENCE_MODE_UNSPECIFIED';
  
  public const RESILIENCE_MODE_HIGH_RESILIENCE = 'HIGH_RESILIENCE';
  
  public $airflowByoidUri;
  
  public $airflowUri;
  
  public $dagGcsPrefix;
  protected $dataRetentionConfigType = DataRetentionConfig::class;
  protected $dataRetentionConfigDataType = '';
  protected $databaseConfigType = DatabaseConfig::class;
  protected $databaseConfigDataType = '';
  protected $encryptionConfigType = EncryptionConfig::class;
  protected $encryptionConfigDataType = '';
  
  public $environmentSize;
  
  public $gkeCluster;
  protected $maintenanceWindowType = MaintenanceWindow::class;
  protected $maintenanceWindowDataType = '';
  protected $masterAuthorizedNetworksConfigType = MasterAuthorizedNetworksConfig::class;
  protected $masterAuthorizedNetworksConfigDataType = '';
  protected $nodeConfigType = NodeConfig::class;
  protected $nodeConfigDataType = '';
  
  public $nodeCount;
  protected $privateEnvironmentConfigType = PrivateEnvironmentConfig::class;
  protected $privateEnvironmentConfigDataType = '';
  protected $recoveryConfigType = RecoveryConfig::class;
  protected $recoveryConfigDataType = '';
  
  public $resilienceMode;
  protected $softwareConfigType = SoftwareConfig::class;
  protected $softwareConfigDataType = '';
  protected $webServerConfigType = WebServerConfig::class;
  protected $webServerConfigDataType = '';
  protected $webServerNetworkAccessControlType = WebServerNetworkAccessControl::class;
  protected $webServerNetworkAccessControlDataType = '';
  protected $workloadsConfigType = WorkloadsConfig::class;
  protected $workloadsConfigDataType = '';

  
  public function setAirflowByoidUri($airflowByoidUri)
  {
    $this->airflowByoidUri = $airflowByoidUri;
  }
  
  public function getAirflowByoidUri()
  {
    return $this->airflowByoidUri;
  }
  
  public function setAirflowUri($airflowUri)
  {
    $this->airflowUri = $airflowUri;
  }
  
  public function getAirflowUri()
  {
    return $this->airflowUri;
  }
  
  public function setDagGcsPrefix($dagGcsPrefix)
  {
    $this->dagGcsPrefix = $dagGcsPrefix;
  }
  
  public function getDagGcsPrefix()
  {
    return $this->dagGcsPrefix;
  }
  
  public function setDataRetentionConfig(DataRetentionConfig $dataRetentionConfig)
  {
    $this->dataRetentionConfig = $dataRetentionConfig;
  }
  
  public function getDataRetentionConfig()
  {
    return $this->dataRetentionConfig;
  }
  
  public function setDatabaseConfig(DatabaseConfig $databaseConfig)
  {
    $this->databaseConfig = $databaseConfig;
  }
  
  public function getDatabaseConfig()
  {
    return $this->databaseConfig;
  }
  
  public function setEncryptionConfig(EncryptionConfig $encryptionConfig)
  {
    $this->encryptionConfig = $encryptionConfig;
  }
  
  public function getEncryptionConfig()
  {
    return $this->encryptionConfig;
  }
  
  public function setEnvironmentSize($environmentSize)
  {
    $this->environmentSize = $environmentSize;
  }
  
  public function getEnvironmentSize()
  {
    return $this->environmentSize;
  }
  
  public function setGkeCluster($gkeCluster)
  {
    $this->gkeCluster = $gkeCluster;
  }
  
  public function getGkeCluster()
  {
    return $this->gkeCluster;
  }
  
  public function setMaintenanceWindow(MaintenanceWindow $maintenanceWindow)
  {
    $this->maintenanceWindow = $maintenanceWindow;
  }
  
  public function getMaintenanceWindow()
  {
    return $this->maintenanceWindow;
  }
  
  public function setMasterAuthorizedNetworksConfig(MasterAuthorizedNetworksConfig $masterAuthorizedNetworksConfig)
  {
    $this->masterAuthorizedNetworksConfig = $masterAuthorizedNetworksConfig;
  }
  
  public function getMasterAuthorizedNetworksConfig()
  {
    return $this->masterAuthorizedNetworksConfig;
  }
  
  public function setNodeConfig(NodeConfig $nodeConfig)
  {
    $this->nodeConfig = $nodeConfig;
  }
  
  public function getNodeConfig()
  {
    return $this->nodeConfig;
  }
  
  public function setNodeCount($nodeCount)
  {
    $this->nodeCount = $nodeCount;
  }
  
  public function getNodeCount()
  {
    return $this->nodeCount;
  }
  
  public function setPrivateEnvironmentConfig(PrivateEnvironmentConfig $privateEnvironmentConfig)
  {
    $this->privateEnvironmentConfig = $privateEnvironmentConfig;
  }
  
  public function getPrivateEnvironmentConfig()
  {
    return $this->privateEnvironmentConfig;
  }
  
  public function setRecoveryConfig(RecoveryConfig $recoveryConfig)
  {
    $this->recoveryConfig = $recoveryConfig;
  }
  
  public function getRecoveryConfig()
  {
    return $this->recoveryConfig;
  }
  
  public function setResilienceMode($resilienceMode)
  {
    $this->resilienceMode = $resilienceMode;
  }
  
  public function getResilienceMode()
  {
    return $this->resilienceMode;
  }
  
  public function setSoftwareConfig(SoftwareConfig $softwareConfig)
  {
    $this->softwareConfig = $softwareConfig;
  }
  
  public function getSoftwareConfig()
  {
    return $this->softwareConfig;
  }
  
  public function setWebServerConfig(WebServerConfig $webServerConfig)
  {
    $this->webServerConfig = $webServerConfig;
  }
  
  public function getWebServerConfig()
  {
    return $this->webServerConfig;
  }
  
  public function setWebServerNetworkAccessControl(WebServerNetworkAccessControl $webServerNetworkAccessControl)
  {
    $this->webServerNetworkAccessControl = $webServerNetworkAccessControl;
  }
  
  public function getWebServerNetworkAccessControl()
  {
    return $this->webServerNetworkAccessControl;
  }
  
  public function setWorkloadsConfig(WorkloadsConfig $workloadsConfig)
  {
    $this->workloadsConfig = $workloadsConfig;
  }
  
  public function getWorkloadsConfig()
  {
    return $this->workloadsConfig;
  }
}


class_alias(EnvironmentConfig::class, 'Google_Service_CloudComposer_EnvironmentConfig');

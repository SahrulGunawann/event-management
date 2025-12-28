<?php


namespace Google\Service\Dataproc;

class ClusterConfig extends \Google\Collection
{
  
  public const CLUSTER_TIER_CLUSTER_TIER_UNSPECIFIED = 'CLUSTER_TIER_UNSPECIFIED';
  
  public const CLUSTER_TIER_CLUSTER_TIER_STANDARD = 'CLUSTER_TIER_STANDARD';
  
  public const CLUSTER_TIER_CLUSTER_TIER_PREMIUM = 'CLUSTER_TIER_PREMIUM';
  
  public const CLUSTER_TYPE_CLUSTER_TYPE_UNSPECIFIED = 'CLUSTER_TYPE_UNSPECIFIED';
  
  public const CLUSTER_TYPE_STANDARD = 'STANDARD';
  
  public const CLUSTER_TYPE_SINGLE_NODE = 'SINGLE_NODE';
  
  public const CLUSTER_TYPE_ZERO_SCALE = 'ZERO_SCALE';
  protected $collection_key = 'initializationActions';
  protected $autoscalingConfigType = AutoscalingConfig::class;
  protected $autoscalingConfigDataType = '';
  protected $auxiliaryNodeGroupsType = AuxiliaryNodeGroup::class;
  protected $auxiliaryNodeGroupsDataType = 'array';
  
  public $clusterTier;
  
  public $clusterType;
  
  public $configBucket;
  protected $dataprocMetricConfigType = DataprocMetricConfig::class;
  protected $dataprocMetricConfigDataType = '';
  
  public $diagnosticBucket;
  protected $encryptionConfigType = EncryptionConfig::class;
  protected $encryptionConfigDataType = '';
  protected $endpointConfigType = EndpointConfig::class;
  protected $endpointConfigDataType = '';
  protected $gceClusterConfigType = GceClusterConfig::class;
  protected $gceClusterConfigDataType = '';
  protected $gkeClusterConfigType = GkeClusterConfig::class;
  protected $gkeClusterConfigDataType = '';
  protected $initializationActionsType = NodeInitializationAction::class;
  protected $initializationActionsDataType = 'array';
  protected $lifecycleConfigType = LifecycleConfig::class;
  protected $lifecycleConfigDataType = '';
  protected $masterConfigType = InstanceGroupConfig::class;
  protected $masterConfigDataType = '';
  protected $metastoreConfigType = MetastoreConfig::class;
  protected $metastoreConfigDataType = '';
  protected $secondaryWorkerConfigType = InstanceGroupConfig::class;
  protected $secondaryWorkerConfigDataType = '';
  protected $securityConfigType = SecurityConfig::class;
  protected $securityConfigDataType = '';
  protected $softwareConfigType = SoftwareConfig::class;
  protected $softwareConfigDataType = '';
  
  public $tempBucket;
  protected $workerConfigType = InstanceGroupConfig::class;
  protected $workerConfigDataType = '';

  
  public function setAutoscalingConfig(AutoscalingConfig $autoscalingConfig)
  {
    $this->autoscalingConfig = $autoscalingConfig;
  }
  
  public function getAutoscalingConfig()
  {
    return $this->autoscalingConfig;
  }
  
  public function setAuxiliaryNodeGroups($auxiliaryNodeGroups)
  {
    $this->auxiliaryNodeGroups = $auxiliaryNodeGroups;
  }
  
  public function getAuxiliaryNodeGroups()
  {
    return $this->auxiliaryNodeGroups;
  }
  
  public function setClusterTier($clusterTier)
  {
    $this->clusterTier = $clusterTier;
  }
  
  public function getClusterTier()
  {
    return $this->clusterTier;
  }
  
  public function setClusterType($clusterType)
  {
    $this->clusterType = $clusterType;
  }
  
  public function getClusterType()
  {
    return $this->clusterType;
  }
  
  public function setConfigBucket($configBucket)
  {
    $this->configBucket = $configBucket;
  }
  
  public function getConfigBucket()
  {
    return $this->configBucket;
  }
  
  public function setDataprocMetricConfig(DataprocMetricConfig $dataprocMetricConfig)
  {
    $this->dataprocMetricConfig = $dataprocMetricConfig;
  }
  
  public function getDataprocMetricConfig()
  {
    return $this->dataprocMetricConfig;
  }
  
  public function setDiagnosticBucket($diagnosticBucket)
  {
    $this->diagnosticBucket = $diagnosticBucket;
  }
  
  public function getDiagnosticBucket()
  {
    return $this->diagnosticBucket;
  }
  
  public function setEncryptionConfig(EncryptionConfig $encryptionConfig)
  {
    $this->encryptionConfig = $encryptionConfig;
  }
  
  public function getEncryptionConfig()
  {
    return $this->encryptionConfig;
  }
  
  public function setEndpointConfig(EndpointConfig $endpointConfig)
  {
    $this->endpointConfig = $endpointConfig;
  }
  
  public function getEndpointConfig()
  {
    return $this->endpointConfig;
  }
  
  public function setGceClusterConfig(GceClusterConfig $gceClusterConfig)
  {
    $this->gceClusterConfig = $gceClusterConfig;
  }
  
  public function getGceClusterConfig()
  {
    return $this->gceClusterConfig;
  }
  
  public function setGkeClusterConfig(GkeClusterConfig $gkeClusterConfig)
  {
    $this->gkeClusterConfig = $gkeClusterConfig;
  }
  
  public function getGkeClusterConfig()
  {
    return $this->gkeClusterConfig;
  }
  
  public function setInitializationActions($initializationActions)
  {
    $this->initializationActions = $initializationActions;
  }
  
  public function getInitializationActions()
  {
    return $this->initializationActions;
  }
  
  public function setLifecycleConfig(LifecycleConfig $lifecycleConfig)
  {
    $this->lifecycleConfig = $lifecycleConfig;
  }
  
  public function getLifecycleConfig()
  {
    return $this->lifecycleConfig;
  }
  
  public function setMasterConfig(InstanceGroupConfig $masterConfig)
  {
    $this->masterConfig = $masterConfig;
  }
  
  public function getMasterConfig()
  {
    return $this->masterConfig;
  }
  
  public function setMetastoreConfig(MetastoreConfig $metastoreConfig)
  {
    $this->metastoreConfig = $metastoreConfig;
  }
  
  public function getMetastoreConfig()
  {
    return $this->metastoreConfig;
  }
  
  public function setSecondaryWorkerConfig(InstanceGroupConfig $secondaryWorkerConfig)
  {
    $this->secondaryWorkerConfig = $secondaryWorkerConfig;
  }
  
  public function getSecondaryWorkerConfig()
  {
    return $this->secondaryWorkerConfig;
  }
  
  public function setSecurityConfig(SecurityConfig $securityConfig)
  {
    $this->securityConfig = $securityConfig;
  }
  
  public function getSecurityConfig()
  {
    return $this->securityConfig;
  }
  
  public function setSoftwareConfig(SoftwareConfig $softwareConfig)
  {
    $this->softwareConfig = $softwareConfig;
  }
  
  public function getSoftwareConfig()
  {
    return $this->softwareConfig;
  }
  
  public function setTempBucket($tempBucket)
  {
    $this->tempBucket = $tempBucket;
  }
  
  public function getTempBucket()
  {
    return $this->tempBucket;
  }
  
  public function setWorkerConfig(InstanceGroupConfig $workerConfig)
  {
    $this->workerConfig = $workerConfig;
  }
  
  public function getWorkerConfig()
  {
    return $this->workerConfig;
  }
}


class_alias(ClusterConfig::class, 'Google_Service_Dataproc_ClusterConfig');

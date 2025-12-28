<?php


namespace Google\Service\Container;

class AddonsConfig extends \Google\Model
{
  protected $cloudRunConfigType = CloudRunConfig::class;
  protected $cloudRunConfigDataType = '';
  protected $configConnectorConfigType = ConfigConnectorConfig::class;
  protected $configConnectorConfigDataType = '';
  protected $dnsCacheConfigType = DnsCacheConfig::class;
  protected $dnsCacheConfigDataType = '';
  protected $gcePersistentDiskCsiDriverConfigType = GcePersistentDiskCsiDriverConfig::class;
  protected $gcePersistentDiskCsiDriverConfigDataType = '';
  protected $gcpFilestoreCsiDriverConfigType = GcpFilestoreCsiDriverConfig::class;
  protected $gcpFilestoreCsiDriverConfigDataType = '';
  protected $gcsFuseCsiDriverConfigType = GcsFuseCsiDriverConfig::class;
  protected $gcsFuseCsiDriverConfigDataType = '';
  protected $gkeBackupAgentConfigType = GkeBackupAgentConfig::class;
  protected $gkeBackupAgentConfigDataType = '';
  protected $highScaleCheckpointingConfigType = HighScaleCheckpointingConfig::class;
  protected $highScaleCheckpointingConfigDataType = '';
  protected $horizontalPodAutoscalingType = HorizontalPodAutoscaling::class;
  protected $horizontalPodAutoscalingDataType = '';
  protected $httpLoadBalancingType = HttpLoadBalancing::class;
  protected $httpLoadBalancingDataType = '';
  protected $kubernetesDashboardType = KubernetesDashboard::class;
  protected $kubernetesDashboardDataType = '';
  protected $lustreCsiDriverConfigType = LustreCsiDriverConfig::class;
  protected $lustreCsiDriverConfigDataType = '';
  protected $networkPolicyConfigType = NetworkPolicyConfig::class;
  protected $networkPolicyConfigDataType = '';
  protected $parallelstoreCsiDriverConfigType = ParallelstoreCsiDriverConfig::class;
  protected $parallelstoreCsiDriverConfigDataType = '';
  protected $rayOperatorConfigType = RayOperatorConfig::class;
  protected $rayOperatorConfigDataType = '';
  protected $statefulHaConfigType = StatefulHAConfig::class;
  protected $statefulHaConfigDataType = '';

  
  public function setCloudRunConfig(CloudRunConfig $cloudRunConfig)
  {
    $this->cloudRunConfig = $cloudRunConfig;
  }
  
  public function getCloudRunConfig()
  {
    return $this->cloudRunConfig;
  }
  
  public function setConfigConnectorConfig(ConfigConnectorConfig $configConnectorConfig)
  {
    $this->configConnectorConfig = $configConnectorConfig;
  }
  
  public function getConfigConnectorConfig()
  {
    return $this->configConnectorConfig;
  }
  
  public function setDnsCacheConfig(DnsCacheConfig $dnsCacheConfig)
  {
    $this->dnsCacheConfig = $dnsCacheConfig;
  }
  
  public function getDnsCacheConfig()
  {
    return $this->dnsCacheConfig;
  }
  
  public function setGcePersistentDiskCsiDriverConfig(GcePersistentDiskCsiDriverConfig $gcePersistentDiskCsiDriverConfig)
  {
    $this->gcePersistentDiskCsiDriverConfig = $gcePersistentDiskCsiDriverConfig;
  }
  
  public function getGcePersistentDiskCsiDriverConfig()
  {
    return $this->gcePersistentDiskCsiDriverConfig;
  }
  
  public function setGcpFilestoreCsiDriverConfig(GcpFilestoreCsiDriverConfig $gcpFilestoreCsiDriverConfig)
  {
    $this->gcpFilestoreCsiDriverConfig = $gcpFilestoreCsiDriverConfig;
  }
  
  public function getGcpFilestoreCsiDriverConfig()
  {
    return $this->gcpFilestoreCsiDriverConfig;
  }
  
  public function setGcsFuseCsiDriverConfig(GcsFuseCsiDriverConfig $gcsFuseCsiDriverConfig)
  {
    $this->gcsFuseCsiDriverConfig = $gcsFuseCsiDriverConfig;
  }
  
  public function getGcsFuseCsiDriverConfig()
  {
    return $this->gcsFuseCsiDriverConfig;
  }
  
  public function setGkeBackupAgentConfig(GkeBackupAgentConfig $gkeBackupAgentConfig)
  {
    $this->gkeBackupAgentConfig = $gkeBackupAgentConfig;
  }
  
  public function getGkeBackupAgentConfig()
  {
    return $this->gkeBackupAgentConfig;
  }
  
  public function setHighScaleCheckpointingConfig(HighScaleCheckpointingConfig $highScaleCheckpointingConfig)
  {
    $this->highScaleCheckpointingConfig = $highScaleCheckpointingConfig;
  }
  
  public function getHighScaleCheckpointingConfig()
  {
    return $this->highScaleCheckpointingConfig;
  }
  
  public function setHorizontalPodAutoscaling(HorizontalPodAutoscaling $horizontalPodAutoscaling)
  {
    $this->horizontalPodAutoscaling = $horizontalPodAutoscaling;
  }
  
  public function getHorizontalPodAutoscaling()
  {
    return $this->horizontalPodAutoscaling;
  }
  
  public function setHttpLoadBalancing(HttpLoadBalancing $httpLoadBalancing)
  {
    $this->httpLoadBalancing = $httpLoadBalancing;
  }
  
  public function getHttpLoadBalancing()
  {
    return $this->httpLoadBalancing;
  }
  
  public function setKubernetesDashboard(KubernetesDashboard $kubernetesDashboard)
  {
    $this->kubernetesDashboard = $kubernetesDashboard;
  }
  
  public function getKubernetesDashboard()
  {
    return $this->kubernetesDashboard;
  }
  
  public function setLustreCsiDriverConfig(LustreCsiDriverConfig $lustreCsiDriverConfig)
  {
    $this->lustreCsiDriverConfig = $lustreCsiDriverConfig;
  }
  
  public function getLustreCsiDriverConfig()
  {
    return $this->lustreCsiDriverConfig;
  }
  
  public function setNetworkPolicyConfig(NetworkPolicyConfig $networkPolicyConfig)
  {
    $this->networkPolicyConfig = $networkPolicyConfig;
  }
  
  public function getNetworkPolicyConfig()
  {
    return $this->networkPolicyConfig;
  }
  
  public function setParallelstoreCsiDriverConfig(ParallelstoreCsiDriverConfig $parallelstoreCsiDriverConfig)
  {
    $this->parallelstoreCsiDriverConfig = $parallelstoreCsiDriverConfig;
  }
  
  public function getParallelstoreCsiDriverConfig()
  {
    return $this->parallelstoreCsiDriverConfig;
  }
  
  public function setRayOperatorConfig(RayOperatorConfig $rayOperatorConfig)
  {
    $this->rayOperatorConfig = $rayOperatorConfig;
  }
  
  public function getRayOperatorConfig()
  {
    return $this->rayOperatorConfig;
  }
  
  public function setStatefulHaConfig(StatefulHAConfig $statefulHaConfig)
  {
    $this->statefulHaConfig = $statefulHaConfig;
  }
  
  public function getStatefulHaConfig()
  {
    return $this->statefulHaConfig;
  }
}


class_alias(AddonsConfig::class, 'Google_Service_Container_AddonsConfig');

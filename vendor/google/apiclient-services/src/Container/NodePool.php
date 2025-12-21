<?php


namespace Google\Service\Container;

class NodePool extends \Google\Collection
{
  
  public const STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const STATUS_PROVISIONING = 'PROVISIONING';
  
  public const STATUS_RUNNING = 'RUNNING';
  
  public const STATUS_RUNNING_WITH_ERROR = 'RUNNING_WITH_ERROR';
  
  public const STATUS_RECONCILING = 'RECONCILING';
  
  public const STATUS_STOPPING = 'STOPPING';
  
  public const STATUS_ERROR = 'ERROR';
  protected $collection_key = 'locations';
  protected $autopilotConfigType = AutopilotConfig::class;
  protected $autopilotConfigDataType = '';
  protected $autoscalingType = NodePoolAutoscaling::class;
  protected $autoscalingDataType = '';
  protected $bestEffortProvisioningType = BestEffortProvisioning::class;
  protected $bestEffortProvisioningDataType = '';
  protected $conditionsType = StatusCondition::class;
  protected $conditionsDataType = 'array';
  protected $configType = NodeConfig::class;
  protected $configDataType = '';
  
  public $etag;
  
  public $initialNodeCount;
  
  public $instanceGroupUrls;
  
  public $locations;
  protected $managementType = NodeManagement::class;
  protected $managementDataType = '';
  protected $maxPodsConstraintType = MaxPodsConstraint::class;
  protected $maxPodsConstraintDataType = '';
  
  public $name;
  protected $networkConfigType = NodeNetworkConfig::class;
  protected $networkConfigDataType = '';
  protected $nodeDrainConfigType = NodeDrainConfig::class;
  protected $nodeDrainConfigDataType = '';
  protected $placementPolicyType = PlacementPolicy::class;
  protected $placementPolicyDataType = '';
  
  public $podIpv4CidrSize;
  protected $queuedProvisioningType = QueuedProvisioning::class;
  protected $queuedProvisioningDataType = '';
  
  public $selfLink;
  
  public $status;
  
  public $statusMessage;
  protected $updateInfoType = UpdateInfo::class;
  protected $updateInfoDataType = '';
  protected $upgradeSettingsType = UpgradeSettings::class;
  protected $upgradeSettingsDataType = '';
  
  public $version;

  
  public function setAutopilotConfig(AutopilotConfig $autopilotConfig)
  {
    $this->autopilotConfig = $autopilotConfig;
  }
  
  public function getAutopilotConfig()
  {
    return $this->autopilotConfig;
  }
  
  public function setAutoscaling(NodePoolAutoscaling $autoscaling)
  {
    $this->autoscaling = $autoscaling;
  }
  
  public function getAutoscaling()
  {
    return $this->autoscaling;
  }
  
  public function setBestEffortProvisioning(BestEffortProvisioning $bestEffortProvisioning)
  {
    $this->bestEffortProvisioning = $bestEffortProvisioning;
  }
  
  public function getBestEffortProvisioning()
  {
    return $this->bestEffortProvisioning;
  }
  
  public function setConditions($conditions)
  {
    $this->conditions = $conditions;
  }
  
  public function getConditions()
  {
    return $this->conditions;
  }
  
  public function setConfig(NodeConfig $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setInitialNodeCount($initialNodeCount)
  {
    $this->initialNodeCount = $initialNodeCount;
  }
  
  public function getInitialNodeCount()
  {
    return $this->initialNodeCount;
  }
  
  public function setInstanceGroupUrls($instanceGroupUrls)
  {
    $this->instanceGroupUrls = $instanceGroupUrls;
  }
  
  public function getInstanceGroupUrls()
  {
    return $this->instanceGroupUrls;
  }
  
  public function setLocations($locations)
  {
    $this->locations = $locations;
  }
  
  public function getLocations()
  {
    return $this->locations;
  }
  
  public function setManagement(NodeManagement $management)
  {
    $this->management = $management;
  }
  
  public function getManagement()
  {
    return $this->management;
  }
  
  public function setMaxPodsConstraint(MaxPodsConstraint $maxPodsConstraint)
  {
    $this->maxPodsConstraint = $maxPodsConstraint;
  }
  
  public function getMaxPodsConstraint()
  {
    return $this->maxPodsConstraint;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetworkConfig(NodeNetworkConfig $networkConfig)
  {
    $this->networkConfig = $networkConfig;
  }
  
  public function getNetworkConfig()
  {
    return $this->networkConfig;
  }
  
  public function setNodeDrainConfig(NodeDrainConfig $nodeDrainConfig)
  {
    $this->nodeDrainConfig = $nodeDrainConfig;
  }
  
  public function getNodeDrainConfig()
  {
    return $this->nodeDrainConfig;
  }
  
  public function setPlacementPolicy(PlacementPolicy $placementPolicy)
  {
    $this->placementPolicy = $placementPolicy;
  }
  
  public function getPlacementPolicy()
  {
    return $this->placementPolicy;
  }
  
  public function setPodIpv4CidrSize($podIpv4CidrSize)
  {
    $this->podIpv4CidrSize = $podIpv4CidrSize;
  }
  
  public function getPodIpv4CidrSize()
  {
    return $this->podIpv4CidrSize;
  }
  
  public function setQueuedProvisioning(QueuedProvisioning $queuedProvisioning)
  {
    $this->queuedProvisioning = $queuedProvisioning;
  }
  
  public function getQueuedProvisioning()
  {
    return $this->queuedProvisioning;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setStatusMessage($statusMessage)
  {
    $this->statusMessage = $statusMessage;
  }
  
  public function getStatusMessage()
  {
    return $this->statusMessage;
  }
  
  public function setUpdateInfo(UpdateInfo $updateInfo)
  {
    $this->updateInfo = $updateInfo;
  }
  
  public function getUpdateInfo()
  {
    return $this->updateInfo;
  }
  
  public function setUpgradeSettings(UpgradeSettings $upgradeSettings)
  {
    $this->upgradeSettings = $upgradeSettings;
  }
  
  public function getUpgradeSettings()
  {
    return $this->upgradeSettings;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(NodePool::class, 'Google_Service_Container_NodePool');

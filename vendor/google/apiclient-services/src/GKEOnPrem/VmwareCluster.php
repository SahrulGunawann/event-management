<?php


namespace Google\Service\GKEOnPrem;

class VmwareCluster extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PROVISIONING = 'PROVISIONING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_RECONCILING = 'RECONCILING';
  
  public const STATE_STOPPING = 'STOPPING';
  
  public const STATE_ERROR = 'ERROR';
  
  public const STATE_DEGRADED = 'DEGRADED';
  
  public $adminClusterMembership;
  
  public $adminClusterName;
  
  public $annotations;
  protected $antiAffinityGroupsType = VmwareAAGConfig::class;
  protected $antiAffinityGroupsDataType = '';
  protected $authorizationType = Authorization::class;
  protected $authorizationDataType = '';
  protected $autoRepairConfigType = VmwareAutoRepairConfig::class;
  protected $autoRepairConfigDataType = '';
  protected $binaryAuthorizationType = BinaryAuthorization::class;
  protected $binaryAuthorizationDataType = '';
  protected $controlPlaneNodeType = VmwareControlPlaneNodeConfig::class;
  protected $controlPlaneNodeDataType = '';
  
  public $createTime;
  protected $dataplaneV2Type = VmwareDataplaneV2Config::class;
  protected $dataplaneV2DataType = '';
  
  public $deleteTime;
  
  public $description;
  
  public $disableBundledIngress;
  
  public $enableAdvancedCluster;
  
  public $enableControlPlaneV2;
  
  public $endpoint;
  
  public $etag;
  protected $fleetType = Fleet::class;
  protected $fleetDataType = '';
  protected $loadBalancerType = VmwareLoadBalancerConfig::class;
  protected $loadBalancerDataType = '';
  
  public $localName;
  
  public $name;
  protected $networkConfigType = VmwareNetworkConfig::class;
  protected $networkConfigDataType = '';
  
  public $onPremVersion;
  
  public $reconciling;
  
  public $state;
  protected $statusType = ResourceStatus::class;
  protected $statusDataType = '';
  protected $storageType = VmwareStorageConfig::class;
  protected $storageDataType = '';
  
  public $uid;
  
  public $updateTime;
  protected $upgradePolicyType = VmwareClusterUpgradePolicy::class;
  protected $upgradePolicyDataType = '';
  protected $validationCheckType = ValidationCheck::class;
  protected $validationCheckDataType = '';
  protected $vcenterType = VmwareVCenterConfig::class;
  protected $vcenterDataType = '';
  
  public $vmTrackingEnabled;

  
  public function setAdminClusterMembership($adminClusterMembership)
  {
    $this->adminClusterMembership = $adminClusterMembership;
  }
  
  public function getAdminClusterMembership()
  {
    return $this->adminClusterMembership;
  }
  
  public function setAdminClusterName($adminClusterName)
  {
    $this->adminClusterName = $adminClusterName;
  }
  
  public function getAdminClusterName()
  {
    return $this->adminClusterName;
  }
  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setAntiAffinityGroups(VmwareAAGConfig $antiAffinityGroups)
  {
    $this->antiAffinityGroups = $antiAffinityGroups;
  }
  
  public function getAntiAffinityGroups()
  {
    return $this->antiAffinityGroups;
  }
  
  public function setAuthorization(Authorization $authorization)
  {
    $this->authorization = $authorization;
  }
  
  public function getAuthorization()
  {
    return $this->authorization;
  }
  
  public function setAutoRepairConfig(VmwareAutoRepairConfig $autoRepairConfig)
  {
    $this->autoRepairConfig = $autoRepairConfig;
  }
  
  public function getAutoRepairConfig()
  {
    return $this->autoRepairConfig;
  }
  
  public function setBinaryAuthorization(BinaryAuthorization $binaryAuthorization)
  {
    $this->binaryAuthorization = $binaryAuthorization;
  }
  
  public function getBinaryAuthorization()
  {
    return $this->binaryAuthorization;
  }
  
  public function setControlPlaneNode(VmwareControlPlaneNodeConfig $controlPlaneNode)
  {
    $this->controlPlaneNode = $controlPlaneNode;
  }
  
  public function getControlPlaneNode()
  {
    return $this->controlPlaneNode;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDataplaneV2(VmwareDataplaneV2Config $dataplaneV2)
  {
    $this->dataplaneV2 = $dataplaneV2;
  }
  
  public function getDataplaneV2()
  {
    return $this->dataplaneV2;
  }
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisableBundledIngress($disableBundledIngress)
  {
    $this->disableBundledIngress = $disableBundledIngress;
  }
  
  public function getDisableBundledIngress()
  {
    return $this->disableBundledIngress;
  }
  
  public function setEnableAdvancedCluster($enableAdvancedCluster)
  {
    $this->enableAdvancedCluster = $enableAdvancedCluster;
  }
  
  public function getEnableAdvancedCluster()
  {
    return $this->enableAdvancedCluster;
  }
  
  public function setEnableControlPlaneV2($enableControlPlaneV2)
  {
    $this->enableControlPlaneV2 = $enableControlPlaneV2;
  }
  
  public function getEnableControlPlaneV2()
  {
    return $this->enableControlPlaneV2;
  }
  
  public function setEndpoint($endpoint)
  {
    $this->endpoint = $endpoint;
  }
  
  public function getEndpoint()
  {
    return $this->endpoint;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setFleet(Fleet $fleet)
  {
    $this->fleet = $fleet;
  }
  
  public function getFleet()
  {
    return $this->fleet;
  }
  
  public function setLoadBalancer(VmwareLoadBalancerConfig $loadBalancer)
  {
    $this->loadBalancer = $loadBalancer;
  }
  
  public function getLoadBalancer()
  {
    return $this->loadBalancer;
  }
  
  public function setLocalName($localName)
  {
    $this->localName = $localName;
  }
  
  public function getLocalName()
  {
    return $this->localName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetworkConfig(VmwareNetworkConfig $networkConfig)
  {
    $this->networkConfig = $networkConfig;
  }
  
  public function getNetworkConfig()
  {
    return $this->networkConfig;
  }
  
  public function setOnPremVersion($onPremVersion)
  {
    $this->onPremVersion = $onPremVersion;
  }
  
  public function getOnPremVersion()
  {
    return $this->onPremVersion;
  }
  
  public function setReconciling($reconciling)
  {
    $this->reconciling = $reconciling;
  }
  
  public function getReconciling()
  {
    return $this->reconciling;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStatus(ResourceStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setStorage(VmwareStorageConfig $storage)
  {
    $this->storage = $storage;
  }
  
  public function getStorage()
  {
    return $this->storage;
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
  
  public function setUpgradePolicy(VmwareClusterUpgradePolicy $upgradePolicy)
  {
    $this->upgradePolicy = $upgradePolicy;
  }
  
  public function getUpgradePolicy()
  {
    return $this->upgradePolicy;
  }
  
  public function setValidationCheck(ValidationCheck $validationCheck)
  {
    $this->validationCheck = $validationCheck;
  }
  
  public function getValidationCheck()
  {
    return $this->validationCheck;
  }
  
  public function setVcenter(VmwareVCenterConfig $vcenter)
  {
    $this->vcenter = $vcenter;
  }
  
  public function getVcenter()
  {
    return $this->vcenter;
  }
  
  public function setVmTrackingEnabled($vmTrackingEnabled)
  {
    $this->vmTrackingEnabled = $vmTrackingEnabled;
  }
  
  public function getVmTrackingEnabled()
  {
    return $this->vmTrackingEnabled;
  }
}


class_alias(VmwareCluster::class, 'Google_Service_GKEOnPrem_VmwareCluster');

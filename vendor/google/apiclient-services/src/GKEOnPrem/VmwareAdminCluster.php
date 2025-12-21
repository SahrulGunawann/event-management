<?php


namespace Google\Service\GKEOnPrem;

class VmwareAdminCluster extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PROVISIONING = 'PROVISIONING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_RECONCILING = 'RECONCILING';
  
  public const STATE_STOPPING = 'STOPPING';
  
  public const STATE_ERROR = 'ERROR';
  
  public const STATE_DEGRADED = 'DEGRADED';
  protected $addonNodeType = VmwareAdminAddonNodeConfig::class;
  protected $addonNodeDataType = '';
  
  public $annotations;
  protected $antiAffinityGroupsType = VmwareAAGConfig::class;
  protected $antiAffinityGroupsDataType = '';
  protected $authorizationType = VmwareAdminAuthorizationConfig::class;
  protected $authorizationDataType = '';
  protected $autoRepairConfigType = VmwareAutoRepairConfig::class;
  protected $autoRepairConfigDataType = '';
  
  public $bootstrapClusterMembership;
  protected $controlPlaneNodeType = VmwareAdminControlPlaneNodeConfig::class;
  protected $controlPlaneNodeDataType = '';
  
  public $createTime;
  
  public $description;
  
  public $enableAdvancedCluster;
  
  public $endpoint;
  
  public $etag;
  protected $fleetType = Fleet::class;
  protected $fleetDataType = '';
  
  public $imageType;
  protected $loadBalancerType = VmwareAdminLoadBalancerConfig::class;
  protected $loadBalancerDataType = '';
  
  public $localName;
  
  public $name;
  protected $networkConfigType = VmwareAdminNetworkConfig::class;
  protected $networkConfigDataType = '';
  
  public $onPremVersion;
  protected $platformConfigType = VmwarePlatformConfig::class;
  protected $platformConfigDataType = '';
  protected $preparedSecretsType = VmwareAdminPreparedSecretsConfig::class;
  protected $preparedSecretsDataType = '';
  protected $privateRegistryConfigType = VmwareAdminPrivateRegistryConfig::class;
  protected $privateRegistryConfigDataType = '';
  protected $proxyType = VmwareAdminProxy::class;
  protected $proxyDataType = '';
  
  public $reconciling;
  
  public $state;
  protected $statusType = ResourceStatus::class;
  protected $statusDataType = '';
  
  public $uid;
  
  public $updateTime;
  protected $validationCheckType = ValidationCheck::class;
  protected $validationCheckDataType = '';
  protected $vcenterType = VmwareAdminVCenterConfig::class;
  protected $vcenterDataType = '';

  
  public function setAddonNode(VmwareAdminAddonNodeConfig $addonNode)
  {
    $this->addonNode = $addonNode;
  }
  
  public function getAddonNode()
  {
    return $this->addonNode;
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
  
  public function setAuthorization(VmwareAdminAuthorizationConfig $authorization)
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
  
  public function setBootstrapClusterMembership($bootstrapClusterMembership)
  {
    $this->bootstrapClusterMembership = $bootstrapClusterMembership;
  }
  
  public function getBootstrapClusterMembership()
  {
    return $this->bootstrapClusterMembership;
  }
  
  public function setControlPlaneNode(VmwareAdminControlPlaneNodeConfig $controlPlaneNode)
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
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEnableAdvancedCluster($enableAdvancedCluster)
  {
    $this->enableAdvancedCluster = $enableAdvancedCluster;
  }
  
  public function getEnableAdvancedCluster()
  {
    return $this->enableAdvancedCluster;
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
  
  public function setImageType($imageType)
  {
    $this->imageType = $imageType;
  }
  
  public function getImageType()
  {
    return $this->imageType;
  }
  
  public function setLoadBalancer(VmwareAdminLoadBalancerConfig $loadBalancer)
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
  
  public function setNetworkConfig(VmwareAdminNetworkConfig $networkConfig)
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
  
  public function setPlatformConfig(VmwarePlatformConfig $platformConfig)
  {
    $this->platformConfig = $platformConfig;
  }
  
  public function getPlatformConfig()
  {
    return $this->platformConfig;
  }
  
  public function setPreparedSecrets(VmwareAdminPreparedSecretsConfig $preparedSecrets)
  {
    $this->preparedSecrets = $preparedSecrets;
  }
  
  public function getPreparedSecrets()
  {
    return $this->preparedSecrets;
  }
  
  public function setPrivateRegistryConfig(VmwareAdminPrivateRegistryConfig $privateRegistryConfig)
  {
    $this->privateRegistryConfig = $privateRegistryConfig;
  }
  
  public function getPrivateRegistryConfig()
  {
    return $this->privateRegistryConfig;
  }
  
  public function setProxy(VmwareAdminProxy $proxy)
  {
    $this->proxy = $proxy;
  }
  
  public function getProxy()
  {
    return $this->proxy;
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
  
  public function setValidationCheck(ValidationCheck $validationCheck)
  {
    $this->validationCheck = $validationCheck;
  }
  
  public function getValidationCheck()
  {
    return $this->validationCheck;
  }
  
  public function setVcenter(VmwareAdminVCenterConfig $vcenter)
  {
    $this->vcenter = $vcenter;
  }
  
  public function getVcenter()
  {
    return $this->vcenter;
  }
}


class_alias(VmwareAdminCluster::class, 'Google_Service_GKEOnPrem_VmwareAdminCluster');

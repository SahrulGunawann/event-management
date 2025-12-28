<?php


namespace Google\Service\GKEOnPrem;

class BareMetalCluster extends \Google\Model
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
  
  public $bareMetalVersion;
  protected $binaryAuthorizationType = BinaryAuthorization::class;
  protected $binaryAuthorizationDataType = '';
  protected $clusterOperationsType = BareMetalClusterOperationsConfig::class;
  protected $clusterOperationsDataType = '';
  protected $controlPlaneType = BareMetalControlPlaneConfig::class;
  protected $controlPlaneDataType = '';
  
  public $createTime;
  
  public $deleteTime;
  
  public $description;
  
  public $endpoint;
  
  public $etag;
  protected $fleetType = Fleet::class;
  protected $fleetDataType = '';
  protected $loadBalancerType = BareMetalLoadBalancerConfig::class;
  protected $loadBalancerDataType = '';
  
  public $localName;
  
  public $localNamespace;
  protected $maintenanceConfigType = BareMetalMaintenanceConfig::class;
  protected $maintenanceConfigDataType = '';
  protected $maintenanceStatusType = BareMetalMaintenanceStatus::class;
  protected $maintenanceStatusDataType = '';
  
  public $name;
  protected $networkConfigType = BareMetalNetworkConfig::class;
  protected $networkConfigDataType = '';
  protected $nodeAccessConfigType = BareMetalNodeAccessConfig::class;
  protected $nodeAccessConfigDataType = '';
  protected $nodeConfigType = BareMetalWorkloadNodeConfig::class;
  protected $nodeConfigDataType = '';
  protected $osEnvironmentConfigType = BareMetalOsEnvironmentConfig::class;
  protected $osEnvironmentConfigDataType = '';
  protected $proxyType = BareMetalProxyConfig::class;
  protected $proxyDataType = '';
  
  public $reconciling;
  protected $securityConfigType = BareMetalSecurityConfig::class;
  protected $securityConfigDataType = '';
  
  public $state;
  protected $statusType = ResourceStatus::class;
  protected $statusDataType = '';
  protected $storageType = BareMetalStorageConfig::class;
  protected $storageDataType = '';
  
  public $uid;
  
  public $updateTime;
  protected $upgradePolicyType = BareMetalClusterUpgradePolicy::class;
  protected $upgradePolicyDataType = '';
  protected $validationCheckType = ValidationCheck::class;
  protected $validationCheckDataType = '';

  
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
  
  public function setBareMetalVersion($bareMetalVersion)
  {
    $this->bareMetalVersion = $bareMetalVersion;
  }
  
  public function getBareMetalVersion()
  {
    return $this->bareMetalVersion;
  }
  
  public function setBinaryAuthorization(BinaryAuthorization $binaryAuthorization)
  {
    $this->binaryAuthorization = $binaryAuthorization;
  }
  
  public function getBinaryAuthorization()
  {
    return $this->binaryAuthorization;
  }
  
  public function setClusterOperations(BareMetalClusterOperationsConfig $clusterOperations)
  {
    $this->clusterOperations = $clusterOperations;
  }
  
  public function getClusterOperations()
  {
    return $this->clusterOperations;
  }
  
  public function setControlPlane(BareMetalControlPlaneConfig $controlPlane)
  {
    $this->controlPlane = $controlPlane;
  }
  
  public function getControlPlane()
  {
    return $this->controlPlane;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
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
  
  public function setLoadBalancer(BareMetalLoadBalancerConfig $loadBalancer)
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
  
  public function setLocalNamespace($localNamespace)
  {
    $this->localNamespace = $localNamespace;
  }
  
  public function getLocalNamespace()
  {
    return $this->localNamespace;
  }
  
  public function setMaintenanceConfig(BareMetalMaintenanceConfig $maintenanceConfig)
  {
    $this->maintenanceConfig = $maintenanceConfig;
  }
  
  public function getMaintenanceConfig()
  {
    return $this->maintenanceConfig;
  }
  
  public function setMaintenanceStatus(BareMetalMaintenanceStatus $maintenanceStatus)
  {
    $this->maintenanceStatus = $maintenanceStatus;
  }
  
  public function getMaintenanceStatus()
  {
    return $this->maintenanceStatus;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetworkConfig(BareMetalNetworkConfig $networkConfig)
  {
    $this->networkConfig = $networkConfig;
  }
  
  public function getNetworkConfig()
  {
    return $this->networkConfig;
  }
  
  public function setNodeAccessConfig(BareMetalNodeAccessConfig $nodeAccessConfig)
  {
    $this->nodeAccessConfig = $nodeAccessConfig;
  }
  
  public function getNodeAccessConfig()
  {
    return $this->nodeAccessConfig;
  }
  
  public function setNodeConfig(BareMetalWorkloadNodeConfig $nodeConfig)
  {
    $this->nodeConfig = $nodeConfig;
  }
  
  public function getNodeConfig()
  {
    return $this->nodeConfig;
  }
  
  public function setOsEnvironmentConfig(BareMetalOsEnvironmentConfig $osEnvironmentConfig)
  {
    $this->osEnvironmentConfig = $osEnvironmentConfig;
  }
  
  public function getOsEnvironmentConfig()
  {
    return $this->osEnvironmentConfig;
  }
  
  public function setProxy(BareMetalProxyConfig $proxy)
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
  
  public function setSecurityConfig(BareMetalSecurityConfig $securityConfig)
  {
    $this->securityConfig = $securityConfig;
  }
  
  public function getSecurityConfig()
  {
    return $this->securityConfig;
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
  
  public function setStorage(BareMetalStorageConfig $storage)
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
  
  public function setUpgradePolicy(BareMetalClusterUpgradePolicy $upgradePolicy)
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
}


class_alias(BareMetalCluster::class, 'Google_Service_GKEOnPrem_BareMetalCluster');

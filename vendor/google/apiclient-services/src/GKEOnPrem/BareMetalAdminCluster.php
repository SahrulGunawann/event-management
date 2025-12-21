<?php


namespace Google\Service\GKEOnPrem;

class BareMetalAdminCluster extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PROVISIONING = 'PROVISIONING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_RECONCILING = 'RECONCILING';
  
  public const STATE_STOPPING = 'STOPPING';
  
  public const STATE_ERROR = 'ERROR';
  
  public const STATE_DEGRADED = 'DEGRADED';
  
  public $annotations;
  
  public $bareMetalVersion;
  protected $binaryAuthorizationType = BinaryAuthorization::class;
  protected $binaryAuthorizationDataType = '';
  protected $clusterOperationsType = BareMetalAdminClusterOperationsConfig::class;
  protected $clusterOperationsDataType = '';
  protected $controlPlaneType = BareMetalAdminControlPlaneConfig::class;
  protected $controlPlaneDataType = '';
  
  public $createTime;
  
  public $deleteTime;
  
  public $description;
  
  public $endpoint;
  
  public $etag;
  protected $fleetType = Fleet::class;
  protected $fleetDataType = '';
  protected $loadBalancerType = BareMetalAdminLoadBalancerConfig::class;
  protected $loadBalancerDataType = '';
  
  public $localName;
  protected $maintenanceConfigType = BareMetalAdminMaintenanceConfig::class;
  protected $maintenanceConfigDataType = '';
  protected $maintenanceStatusType = BareMetalAdminMaintenanceStatus::class;
  protected $maintenanceStatusDataType = '';
  
  public $name;
  protected $networkConfigType = BareMetalAdminNetworkConfig::class;
  protected $networkConfigDataType = '';
  protected $nodeAccessConfigType = BareMetalAdminNodeAccessConfig::class;
  protected $nodeAccessConfigDataType = '';
  protected $nodeConfigType = BareMetalAdminWorkloadNodeConfig::class;
  protected $nodeConfigDataType = '';
  protected $osEnvironmentConfigType = BareMetalAdminOsEnvironmentConfig::class;
  protected $osEnvironmentConfigDataType = '';
  protected $proxyType = BareMetalAdminProxyConfig::class;
  protected $proxyDataType = '';
  
  public $reconciling;
  protected $securityConfigType = BareMetalAdminSecurityConfig::class;
  protected $securityConfigDataType = '';
  
  public $state;
  protected $statusType = ResourceStatus::class;
  protected $statusDataType = '';
  protected $storageType = BareMetalAdminStorageConfig::class;
  protected $storageDataType = '';
  
  public $uid;
  
  public $updateTime;
  protected $validationCheckType = ValidationCheck::class;
  protected $validationCheckDataType = '';

  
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
  
  public function setClusterOperations(BareMetalAdminClusterOperationsConfig $clusterOperations)
  {
    $this->clusterOperations = $clusterOperations;
  }
  
  public function getClusterOperations()
  {
    return $this->clusterOperations;
  }
  
  public function setControlPlane(BareMetalAdminControlPlaneConfig $controlPlane)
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
  
  public function setLoadBalancer(BareMetalAdminLoadBalancerConfig $loadBalancer)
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
  
  public function setMaintenanceConfig(BareMetalAdminMaintenanceConfig $maintenanceConfig)
  {
    $this->maintenanceConfig = $maintenanceConfig;
  }
  
  public function getMaintenanceConfig()
  {
    return $this->maintenanceConfig;
  }
  
  public function setMaintenanceStatus(BareMetalAdminMaintenanceStatus $maintenanceStatus)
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
  
  public function setNetworkConfig(BareMetalAdminNetworkConfig $networkConfig)
  {
    $this->networkConfig = $networkConfig;
  }
  
  public function getNetworkConfig()
  {
    return $this->networkConfig;
  }
  
  public function setNodeAccessConfig(BareMetalAdminNodeAccessConfig $nodeAccessConfig)
  {
    $this->nodeAccessConfig = $nodeAccessConfig;
  }
  
  public function getNodeAccessConfig()
  {
    return $this->nodeAccessConfig;
  }
  
  public function setNodeConfig(BareMetalAdminWorkloadNodeConfig $nodeConfig)
  {
    $this->nodeConfig = $nodeConfig;
  }
  
  public function getNodeConfig()
  {
    return $this->nodeConfig;
  }
  
  public function setOsEnvironmentConfig(BareMetalAdminOsEnvironmentConfig $osEnvironmentConfig)
  {
    $this->osEnvironmentConfig = $osEnvironmentConfig;
  }
  
  public function getOsEnvironmentConfig()
  {
    return $this->osEnvironmentConfig;
  }
  
  public function setProxy(BareMetalAdminProxyConfig $proxy)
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
  
  public function setSecurityConfig(BareMetalAdminSecurityConfig $securityConfig)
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
  
  public function setStorage(BareMetalAdminStorageConfig $storage)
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
  
  public function setValidationCheck(ValidationCheck $validationCheck)
  {
    $this->validationCheck = $validationCheck;
  }
  
  public function getValidationCheck()
  {
    return $this->validationCheck;
  }
}


class_alias(BareMetalAdminCluster::class, 'Google_Service_GKEOnPrem_BareMetalAdminCluster');

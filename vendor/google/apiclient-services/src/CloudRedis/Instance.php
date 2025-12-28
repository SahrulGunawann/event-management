<?php


namespace Google\Service\CloudRedis;

class Instance extends \Google\Collection
{
  
  public const CONNECT_MODE_CONNECT_MODE_UNSPECIFIED = 'CONNECT_MODE_UNSPECIFIED';
  
  public const CONNECT_MODE_DIRECT_PEERING = 'DIRECT_PEERING';
  
  public const CONNECT_MODE_PRIVATE_SERVICE_ACCESS = 'PRIVATE_SERVICE_ACCESS';
  
  public const READ_REPLICAS_MODE_READ_REPLICAS_MODE_UNSPECIFIED = 'READ_REPLICAS_MODE_UNSPECIFIED';
  
  public const READ_REPLICAS_MODE_READ_REPLICAS_DISABLED = 'READ_REPLICAS_DISABLED';
  
  public const READ_REPLICAS_MODE_READ_REPLICAS_ENABLED = 'READ_REPLICAS_ENABLED';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_READY = 'READY';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_REPAIRING = 'REPAIRING';
  
  public const STATE_MAINTENANCE = 'MAINTENANCE';
  
  public const STATE_IMPORTING = 'IMPORTING';
  
  public const STATE_FAILING_OVER = 'FAILING_OVER';
  
  public const TIER_TIER_UNSPECIFIED = 'TIER_UNSPECIFIED';
  
  public const TIER_BASIC = 'BASIC';
  
  public const TIER_STANDARD_HA = 'STANDARD_HA';
  
  public const TRANSIT_ENCRYPTION_MODE_TRANSIT_ENCRYPTION_MODE_UNSPECIFIED = 'TRANSIT_ENCRYPTION_MODE_UNSPECIFIED';
  
  public const TRANSIT_ENCRYPTION_MODE_SERVER_AUTHENTICATION = 'SERVER_AUTHENTICATION';
  
  public const TRANSIT_ENCRYPTION_MODE_DISABLED = 'DISABLED';
  protected $collection_key = 'suspensionReasons';
  
  public $alternativeLocationId;
  
  public $authEnabled;
  
  public $authorizedNetwork;
  
  public $availableMaintenanceVersions;
  
  public $connectMode;
  
  public $createTime;
  
  public $currentLocationId;
  
  public $customerManagedKey;
  
  public $displayName;
  
  public $host;
  
  public $labels;
  
  public $locationId;
  protected $maintenancePolicyType = MaintenancePolicy::class;
  protected $maintenancePolicyDataType = '';
  protected $maintenanceScheduleType = MaintenanceSchedule::class;
  protected $maintenanceScheduleDataType = '';
  
  public $maintenanceVersion;
  
  public $memorySizeGb;
  
  public $name;
  protected $nodesType = NodeInfo::class;
  protected $nodesDataType = 'array';
  protected $persistenceConfigType = PersistenceConfig::class;
  protected $persistenceConfigDataType = '';
  
  public $persistenceIamIdentity;
  
  public $port;
  
  public $readEndpoint;
  
  public $readEndpointPort;
  
  public $readReplicasMode;
  
  public $redisConfigs;
  
  public $redisVersion;
  
  public $replicaCount;
  
  public $reservedIpRange;
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $secondaryIpRange;
  protected $serverCaCertsType = TlsCertificate::class;
  protected $serverCaCertsDataType = 'array';
  
  public $state;
  
  public $statusMessage;
  
  public $suspensionReasons;
  
  public $tags;
  
  public $tier;
  
  public $transitEncryptionMode;

  
  public function setAlternativeLocationId($alternativeLocationId)
  {
    $this->alternativeLocationId = $alternativeLocationId;
  }
  
  public function getAlternativeLocationId()
  {
    return $this->alternativeLocationId;
  }
  
  public function setAuthEnabled($authEnabled)
  {
    $this->authEnabled = $authEnabled;
  }
  
  public function getAuthEnabled()
  {
    return $this->authEnabled;
  }
  
  public function setAuthorizedNetwork($authorizedNetwork)
  {
    $this->authorizedNetwork = $authorizedNetwork;
  }
  
  public function getAuthorizedNetwork()
  {
    return $this->authorizedNetwork;
  }
  
  public function setAvailableMaintenanceVersions($availableMaintenanceVersions)
  {
    $this->availableMaintenanceVersions = $availableMaintenanceVersions;
  }
  
  public function getAvailableMaintenanceVersions()
  {
    return $this->availableMaintenanceVersions;
  }
  
  public function setConnectMode($connectMode)
  {
    $this->connectMode = $connectMode;
  }
  
  public function getConnectMode()
  {
    return $this->connectMode;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCurrentLocationId($currentLocationId)
  {
    $this->currentLocationId = $currentLocationId;
  }
  
  public function getCurrentLocationId()
  {
    return $this->currentLocationId;
  }
  
  public function setCustomerManagedKey($customerManagedKey)
  {
    $this->customerManagedKey = $customerManagedKey;
  }
  
  public function getCustomerManagedKey()
  {
    return $this->customerManagedKey;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLocationId($locationId)
  {
    $this->locationId = $locationId;
  }
  
  public function getLocationId()
  {
    return $this->locationId;
  }
  
  public function setMaintenancePolicy(MaintenancePolicy $maintenancePolicy)
  {
    $this->maintenancePolicy = $maintenancePolicy;
  }
  
  public function getMaintenancePolicy()
  {
    return $this->maintenancePolicy;
  }
  
  public function setMaintenanceSchedule(MaintenanceSchedule $maintenanceSchedule)
  {
    $this->maintenanceSchedule = $maintenanceSchedule;
  }
  
  public function getMaintenanceSchedule()
  {
    return $this->maintenanceSchedule;
  }
  
  public function setMaintenanceVersion($maintenanceVersion)
  {
    $this->maintenanceVersion = $maintenanceVersion;
  }
  
  public function getMaintenanceVersion()
  {
    return $this->maintenanceVersion;
  }
  
  public function setMemorySizeGb($memorySizeGb)
  {
    $this->memorySizeGb = $memorySizeGb;
  }
  
  public function getMemorySizeGb()
  {
    return $this->memorySizeGb;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNodes($nodes)
  {
    $this->nodes = $nodes;
  }
  
  public function getNodes()
  {
    return $this->nodes;
  }
  
  public function setPersistenceConfig(PersistenceConfig $persistenceConfig)
  {
    $this->persistenceConfig = $persistenceConfig;
  }
  
  public function getPersistenceConfig()
  {
    return $this->persistenceConfig;
  }
  
  public function setPersistenceIamIdentity($persistenceIamIdentity)
  {
    $this->persistenceIamIdentity = $persistenceIamIdentity;
  }
  
  public function getPersistenceIamIdentity()
  {
    return $this->persistenceIamIdentity;
  }
  
  public function setPort($port)
  {
    $this->port = $port;
  }
  
  public function getPort()
  {
    return $this->port;
  }
  
  public function setReadEndpoint($readEndpoint)
  {
    $this->readEndpoint = $readEndpoint;
  }
  
  public function getReadEndpoint()
  {
    return $this->readEndpoint;
  }
  
  public function setReadEndpointPort($readEndpointPort)
  {
    $this->readEndpointPort = $readEndpointPort;
  }
  
  public function getReadEndpointPort()
  {
    return $this->readEndpointPort;
  }
  
  public function setReadReplicasMode($readReplicasMode)
  {
    $this->readReplicasMode = $readReplicasMode;
  }
  
  public function getReadReplicasMode()
  {
    return $this->readReplicasMode;
  }
  
  public function setRedisConfigs($redisConfigs)
  {
    $this->redisConfigs = $redisConfigs;
  }
  
  public function getRedisConfigs()
  {
    return $this->redisConfigs;
  }
  
  public function setRedisVersion($redisVersion)
  {
    $this->redisVersion = $redisVersion;
  }
  
  public function getRedisVersion()
  {
    return $this->redisVersion;
  }
  
  public function setReplicaCount($replicaCount)
  {
    $this->replicaCount = $replicaCount;
  }
  
  public function getReplicaCount()
  {
    return $this->replicaCount;
  }
  
  public function setReservedIpRange($reservedIpRange)
  {
    $this->reservedIpRange = $reservedIpRange;
  }
  
  public function getReservedIpRange()
  {
    return $this->reservedIpRange;
  }
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setSecondaryIpRange($secondaryIpRange)
  {
    $this->secondaryIpRange = $secondaryIpRange;
  }
  
  public function getSecondaryIpRange()
  {
    return $this->secondaryIpRange;
  }
  
  public function setServerCaCerts($serverCaCerts)
  {
    $this->serverCaCerts = $serverCaCerts;
  }
  
  public function getServerCaCerts()
  {
    return $this->serverCaCerts;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStatusMessage($statusMessage)
  {
    $this->statusMessage = $statusMessage;
  }
  
  public function getStatusMessage()
  {
    return $this->statusMessage;
  }
  
  public function setSuspensionReasons($suspensionReasons)
  {
    $this->suspensionReasons = $suspensionReasons;
  }
  
  public function getSuspensionReasons()
  {
    return $this->suspensionReasons;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
  
  public function setTier($tier)
  {
    $this->tier = $tier;
  }
  
  public function getTier()
  {
    return $this->tier;
  }
  
  public function setTransitEncryptionMode($transitEncryptionMode)
  {
    $this->transitEncryptionMode = $transitEncryptionMode;
  }
  
  public function getTransitEncryptionMode()
  {
    return $this->transitEncryptionMode;
  }
}


class_alias(Instance::class, 'Google_Service_CloudRedis_Instance');

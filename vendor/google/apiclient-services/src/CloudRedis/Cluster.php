<?php


namespace Google\Service\CloudRedis;

class Cluster extends \Google\Collection
{
  
  public const AUTHORIZATION_MODE_AUTH_MODE_UNSPECIFIED = 'AUTH_MODE_UNSPECIFIED';
  
  public const AUTHORIZATION_MODE_AUTH_MODE_IAM_AUTH = 'AUTH_MODE_IAM_AUTH';
  
  public const AUTHORIZATION_MODE_AUTH_MODE_DISABLED = 'AUTH_MODE_DISABLED';
  
  public const NODE_TYPE_NODE_TYPE_UNSPECIFIED = 'NODE_TYPE_UNSPECIFIED';
  
  public const NODE_TYPE_REDIS_SHARED_CORE_NANO = 'REDIS_SHARED_CORE_NANO';
  
  public const NODE_TYPE_REDIS_HIGHMEM_MEDIUM = 'REDIS_HIGHMEM_MEDIUM';
  
  public const NODE_TYPE_REDIS_HIGHMEM_XLARGE = 'REDIS_HIGHMEM_XLARGE';
  
  public const NODE_TYPE_REDIS_STANDARD_SMALL = 'REDIS_STANDARD_SMALL';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const TRANSIT_ENCRYPTION_MODE_TRANSIT_ENCRYPTION_MODE_UNSPECIFIED = 'TRANSIT_ENCRYPTION_MODE_UNSPECIFIED';
  
  public const TRANSIT_ENCRYPTION_MODE_TRANSIT_ENCRYPTION_MODE_DISABLED = 'TRANSIT_ENCRYPTION_MODE_DISABLED';
  
  public const TRANSIT_ENCRYPTION_MODE_TRANSIT_ENCRYPTION_MODE_SERVER_AUTHENTICATION = 'TRANSIT_ENCRYPTION_MODE_SERVER_AUTHENTICATION';
  protected $collection_key = 'pscServiceAttachments';
  
  public $allowFewerZonesDeployment;
  
  public $asyncClusterEndpointsDeletionEnabled;
  
  public $authorizationMode;
  protected $automatedBackupConfigType = AutomatedBackupConfig::class;
  protected $automatedBackupConfigDataType = '';
  
  public $availableMaintenanceVersions;
  
  public $backupCollection;
  protected $clusterEndpointsType = ClusterEndpoint::class;
  protected $clusterEndpointsDataType = 'array';
  
  public $createTime;
  protected $crossClusterReplicationConfigType = CrossClusterReplicationConfig::class;
  protected $crossClusterReplicationConfigDataType = '';
  
  public $deletionProtectionEnabled;
  protected $discoveryEndpointsType = DiscoveryEndpoint::class;
  protected $discoveryEndpointsDataType = 'array';
  
  public $effectiveMaintenanceVersion;
  protected $encryptionInfoType = EncryptionInfo::class;
  protected $encryptionInfoDataType = '';
  protected $gcsSourceType = GcsBackupSource::class;
  protected $gcsSourceDataType = '';
  
  public $kmsKey;
  
  public $labels;
  protected $maintenancePolicyType = ClusterMaintenancePolicy::class;
  protected $maintenancePolicyDataType = '';
  protected $maintenanceScheduleType = ClusterMaintenanceSchedule::class;
  protected $maintenanceScheduleDataType = '';
  
  public $maintenanceVersion;
  protected $managedBackupSourceType = ManagedBackupSource::class;
  protected $managedBackupSourceDataType = '';
  
  public $name;
  
  public $nodeType;
  
  public $ondemandMaintenance;
  protected $persistenceConfigType = ClusterPersistenceConfig::class;
  protected $persistenceConfigDataType = '';
  
  public $preciseSizeGb;
  protected $pscConfigsType = PscConfig::class;
  protected $pscConfigsDataType = 'array';
  protected $pscConnectionsType = PscConnection::class;
  protected $pscConnectionsDataType = 'array';
  protected $pscServiceAttachmentsType = PscServiceAttachment::class;
  protected $pscServiceAttachmentsDataType = 'array';
  
  public $redisConfigs;
  
  public $replicaCount;
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $shardCount;
  
  public $simulateMaintenanceEvent;
  
  public $sizeGb;
  
  public $state;
  protected $stateInfoType = StateInfo::class;
  protected $stateInfoDataType = '';
  
  public $transitEncryptionMode;
  
  public $uid;
  protected $zoneDistributionConfigType = ZoneDistributionConfig::class;
  protected $zoneDistributionConfigDataType = '';

  
  public function setAllowFewerZonesDeployment($allowFewerZonesDeployment)
  {
    $this->allowFewerZonesDeployment = $allowFewerZonesDeployment;
  }
  
  public function getAllowFewerZonesDeployment()
  {
    return $this->allowFewerZonesDeployment;
  }
  
  public function setAsyncClusterEndpointsDeletionEnabled($asyncClusterEndpointsDeletionEnabled)
  {
    $this->asyncClusterEndpointsDeletionEnabled = $asyncClusterEndpointsDeletionEnabled;
  }
  
  public function getAsyncClusterEndpointsDeletionEnabled()
  {
    return $this->asyncClusterEndpointsDeletionEnabled;
  }
  
  public function setAuthorizationMode($authorizationMode)
  {
    $this->authorizationMode = $authorizationMode;
  }
  
  public function getAuthorizationMode()
  {
    return $this->authorizationMode;
  }
  
  public function setAutomatedBackupConfig(AutomatedBackupConfig $automatedBackupConfig)
  {
    $this->automatedBackupConfig = $automatedBackupConfig;
  }
  
  public function getAutomatedBackupConfig()
  {
    return $this->automatedBackupConfig;
  }
  
  public function setAvailableMaintenanceVersions($availableMaintenanceVersions)
  {
    $this->availableMaintenanceVersions = $availableMaintenanceVersions;
  }
  
  public function getAvailableMaintenanceVersions()
  {
    return $this->availableMaintenanceVersions;
  }
  
  public function setBackupCollection($backupCollection)
  {
    $this->backupCollection = $backupCollection;
  }
  
  public function getBackupCollection()
  {
    return $this->backupCollection;
  }
  
  public function setClusterEndpoints($clusterEndpoints)
  {
    $this->clusterEndpoints = $clusterEndpoints;
  }
  
  public function getClusterEndpoints()
  {
    return $this->clusterEndpoints;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCrossClusterReplicationConfig(CrossClusterReplicationConfig $crossClusterReplicationConfig)
  {
    $this->crossClusterReplicationConfig = $crossClusterReplicationConfig;
  }
  
  public function getCrossClusterReplicationConfig()
  {
    return $this->crossClusterReplicationConfig;
  }
  
  public function setDeletionProtectionEnabled($deletionProtectionEnabled)
  {
    $this->deletionProtectionEnabled = $deletionProtectionEnabled;
  }
  
  public function getDeletionProtectionEnabled()
  {
    return $this->deletionProtectionEnabled;
  }
  
  public function setDiscoveryEndpoints($discoveryEndpoints)
  {
    $this->discoveryEndpoints = $discoveryEndpoints;
  }
  
  public function getDiscoveryEndpoints()
  {
    return $this->discoveryEndpoints;
  }
  
  public function setEffectiveMaintenanceVersion($effectiveMaintenanceVersion)
  {
    $this->effectiveMaintenanceVersion = $effectiveMaintenanceVersion;
  }
  
  public function getEffectiveMaintenanceVersion()
  {
    return $this->effectiveMaintenanceVersion;
  }
  
  public function setEncryptionInfo(EncryptionInfo $encryptionInfo)
  {
    $this->encryptionInfo = $encryptionInfo;
  }
  
  public function getEncryptionInfo()
  {
    return $this->encryptionInfo;
  }
  
  public function setGcsSource(GcsBackupSource $gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
  }
  
  public function setKmsKey($kmsKey)
  {
    $this->kmsKey = $kmsKey;
  }
  
  public function getKmsKey()
  {
    return $this->kmsKey;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMaintenancePolicy(ClusterMaintenancePolicy $maintenancePolicy)
  {
    $this->maintenancePolicy = $maintenancePolicy;
  }
  
  public function getMaintenancePolicy()
  {
    return $this->maintenancePolicy;
  }
  
  public function setMaintenanceSchedule(ClusterMaintenanceSchedule $maintenanceSchedule)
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
  
  public function setManagedBackupSource(ManagedBackupSource $managedBackupSource)
  {
    $this->managedBackupSource = $managedBackupSource;
  }
  
  public function getManagedBackupSource()
  {
    return $this->managedBackupSource;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNodeType($nodeType)
  {
    $this->nodeType = $nodeType;
  }
  
  public function getNodeType()
  {
    return $this->nodeType;
  }
  
  public function setOndemandMaintenance($ondemandMaintenance)
  {
    $this->ondemandMaintenance = $ondemandMaintenance;
  }
  
  public function getOndemandMaintenance()
  {
    return $this->ondemandMaintenance;
  }
  
  public function setPersistenceConfig(ClusterPersistenceConfig $persistenceConfig)
  {
    $this->persistenceConfig = $persistenceConfig;
  }
  
  public function getPersistenceConfig()
  {
    return $this->persistenceConfig;
  }
  public function setPreciseSizeGb($preciseSizeGb)
  {
    $this->preciseSizeGb = $preciseSizeGb;
  }
  public function getPreciseSizeGb()
  {
    return $this->preciseSizeGb;
  }
  
  public function setPscConfigs($pscConfigs)
  {
    $this->pscConfigs = $pscConfigs;
  }
  
  public function getPscConfigs()
  {
    return $this->pscConfigs;
  }
  
  public function setPscConnections($pscConnections)
  {
    $this->pscConnections = $pscConnections;
  }
  
  public function getPscConnections()
  {
    return $this->pscConnections;
  }
  
  public function setPscServiceAttachments($pscServiceAttachments)
  {
    $this->pscServiceAttachments = $pscServiceAttachments;
  }
  
  public function getPscServiceAttachments()
  {
    return $this->pscServiceAttachments;
  }
  
  public function setRedisConfigs($redisConfigs)
  {
    $this->redisConfigs = $redisConfigs;
  }
  
  public function getRedisConfigs()
  {
    return $this->redisConfigs;
  }
  
  public function setReplicaCount($replicaCount)
  {
    $this->replicaCount = $replicaCount;
  }
  
  public function getReplicaCount()
  {
    return $this->replicaCount;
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
  
  public function setShardCount($shardCount)
  {
    $this->shardCount = $shardCount;
  }
  
  public function getShardCount()
  {
    return $this->shardCount;
  }
  
  public function setSimulateMaintenanceEvent($simulateMaintenanceEvent)
  {
    $this->simulateMaintenanceEvent = $simulateMaintenanceEvent;
  }
  
  public function getSimulateMaintenanceEvent()
  {
    return $this->simulateMaintenanceEvent;
  }
  
  public function setSizeGb($sizeGb)
  {
    $this->sizeGb = $sizeGb;
  }
  
  public function getSizeGb()
  {
    return $this->sizeGb;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateInfo(StateInfo $stateInfo)
  {
    $this->stateInfo = $stateInfo;
  }
  
  public function getStateInfo()
  {
    return $this->stateInfo;
  }
  
  public function setTransitEncryptionMode($transitEncryptionMode)
  {
    $this->transitEncryptionMode = $transitEncryptionMode;
  }
  
  public function getTransitEncryptionMode()
  {
    return $this->transitEncryptionMode;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
  
  public function setZoneDistributionConfig(ZoneDistributionConfig $zoneDistributionConfig)
  {
    $this->zoneDistributionConfig = $zoneDistributionConfig;
  }
  
  public function getZoneDistributionConfig()
  {
    return $this->zoneDistributionConfig;
  }
}


class_alias(Cluster::class, 'Google_Service_CloudRedis_Cluster');

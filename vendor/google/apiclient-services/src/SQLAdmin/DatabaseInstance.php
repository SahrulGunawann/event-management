<?php


namespace Google\Service\SQLAdmin;

class DatabaseInstance extends \Google\Collection
{
  
  public const BACKEND_TYPE_SQL_BACKEND_TYPE_UNSPECIFIED = 'SQL_BACKEND_TYPE_UNSPECIFIED';
  
  public const BACKEND_TYPE_FIRST_GEN = 'FIRST_GEN';
  
  public const BACKEND_TYPE_SECOND_GEN = 'SECOND_GEN';
  
  public const BACKEND_TYPE_EXTERNAL = 'EXTERNAL';
  
  public const DATABASE_VERSION_SQL_DATABASE_VERSION_UNSPECIFIED = 'SQL_DATABASE_VERSION_UNSPECIFIED';
  
  public const DATABASE_VERSION_MYSQL_5_1 = 'MYSQL_5_1';
  
  public const DATABASE_VERSION_MYSQL_5_5 = 'MYSQL_5_5';
  
  public const DATABASE_VERSION_MYSQL_5_6 = 'MYSQL_5_6';
  
  public const DATABASE_VERSION_MYSQL_5_7 = 'MYSQL_5_7';
  
  public const DATABASE_VERSION_MYSQL_8_0 = 'MYSQL_8_0';
  
  public const DATABASE_VERSION_MYSQL_8_0_18 = 'MYSQL_8_0_18';
  
  public const DATABASE_VERSION_MYSQL_8_0_26 = 'MYSQL_8_0_26';
  
  public const DATABASE_VERSION_MYSQL_8_0_27 = 'MYSQL_8_0_27';
  
  public const DATABASE_VERSION_MYSQL_8_0_28 = 'MYSQL_8_0_28';
  
  public const DATABASE_VERSION_MYSQL_8_0_29 = 'MYSQL_8_0_29';
  
  public const DATABASE_VERSION_MYSQL_8_0_30 = 'MYSQL_8_0_30';
  
  public const DATABASE_VERSION_MYSQL_8_0_31 = 'MYSQL_8_0_31';
  
  public const DATABASE_VERSION_MYSQL_8_0_32 = 'MYSQL_8_0_32';
  
  public const DATABASE_VERSION_MYSQL_8_0_33 = 'MYSQL_8_0_33';
  
  public const DATABASE_VERSION_MYSQL_8_0_34 = 'MYSQL_8_0_34';
  
  public const DATABASE_VERSION_MYSQL_8_0_35 = 'MYSQL_8_0_35';
  
  public const DATABASE_VERSION_MYSQL_8_0_36 = 'MYSQL_8_0_36';
  
  public const DATABASE_VERSION_MYSQL_8_0_37 = 'MYSQL_8_0_37';
  
  public const DATABASE_VERSION_MYSQL_8_0_39 = 'MYSQL_8_0_39';
  
  public const DATABASE_VERSION_MYSQL_8_0_40 = 'MYSQL_8_0_40';
  
  public const DATABASE_VERSION_MYSQL_8_0_41 = 'MYSQL_8_0_41';
  
  public const DATABASE_VERSION_MYSQL_8_0_42 = 'MYSQL_8_0_42';
  
  public const DATABASE_VERSION_MYSQL_8_0_43 = 'MYSQL_8_0_43';
  
  public const DATABASE_VERSION_MYSQL_8_0_44 = 'MYSQL_8_0_44';
  
  public const DATABASE_VERSION_MYSQL_8_0_45 = 'MYSQL_8_0_45';
  
  public const DATABASE_VERSION_MYSQL_8_0_46 = 'MYSQL_8_0_46';
  
  public const DATABASE_VERSION_MYSQL_8_4 = 'MYSQL_8_4';
  
  public const DATABASE_VERSION_SQLSERVER_2017_STANDARD = 'SQLSERVER_2017_STANDARD';
  
  public const DATABASE_VERSION_SQLSERVER_2017_ENTERPRISE = 'SQLSERVER_2017_ENTERPRISE';
  
  public const DATABASE_VERSION_SQLSERVER_2017_EXPRESS = 'SQLSERVER_2017_EXPRESS';
  
  public const DATABASE_VERSION_SQLSERVER_2017_WEB = 'SQLSERVER_2017_WEB';
  
  public const DATABASE_VERSION_POSTGRES_9_6 = 'POSTGRES_9_6';
  
  public const DATABASE_VERSION_POSTGRES_10 = 'POSTGRES_10';
  
  public const DATABASE_VERSION_POSTGRES_11 = 'POSTGRES_11';
  
  public const DATABASE_VERSION_POSTGRES_12 = 'POSTGRES_12';
  
  public const DATABASE_VERSION_POSTGRES_13 = 'POSTGRES_13';
  
  public const DATABASE_VERSION_POSTGRES_14 = 'POSTGRES_14';
  
  public const DATABASE_VERSION_POSTGRES_15 = 'POSTGRES_15';
  
  public const DATABASE_VERSION_POSTGRES_16 = 'POSTGRES_16';
  
  public const DATABASE_VERSION_POSTGRES_17 = 'POSTGRES_17';
  
  public const DATABASE_VERSION_POSTGRES_18 = 'POSTGRES_18';
  
  public const DATABASE_VERSION_SQLSERVER_2019_STANDARD = 'SQLSERVER_2019_STANDARD';
  
  public const DATABASE_VERSION_SQLSERVER_2019_ENTERPRISE = 'SQLSERVER_2019_ENTERPRISE';
  
  public const DATABASE_VERSION_SQLSERVER_2019_EXPRESS = 'SQLSERVER_2019_EXPRESS';
  
  public const DATABASE_VERSION_SQLSERVER_2019_WEB = 'SQLSERVER_2019_WEB';
  
  public const DATABASE_VERSION_SQLSERVER_2022_STANDARD = 'SQLSERVER_2022_STANDARD';
  
  public const DATABASE_VERSION_SQLSERVER_2022_ENTERPRISE = 'SQLSERVER_2022_ENTERPRISE';
  
  public const DATABASE_VERSION_SQLSERVER_2022_EXPRESS = 'SQLSERVER_2022_EXPRESS';
  
  public const DATABASE_VERSION_SQLSERVER_2022_WEB = 'SQLSERVER_2022_WEB';
  
  public const INSTANCE_TYPE_SQL_INSTANCE_TYPE_UNSPECIFIED = 'SQL_INSTANCE_TYPE_UNSPECIFIED';
  
  public const INSTANCE_TYPE_CLOUD_SQL_INSTANCE = 'CLOUD_SQL_INSTANCE';
  
  public const INSTANCE_TYPE_ON_PREMISES_INSTANCE = 'ON_PREMISES_INSTANCE';
  
  public const INSTANCE_TYPE_READ_REPLICA_INSTANCE = 'READ_REPLICA_INSTANCE';
  
  public const INSTANCE_TYPE_READ_POOL_INSTANCE = 'READ_POOL_INSTANCE';
  public const SQL_NETWORK_ARCHITECTURE_SQL_NETWORK_ARCHITECTURE_UNSPECIFIED = 'SQL_NETWORK_ARCHITECTURE_UNSPECIFIED';
  
  public const SQL_NETWORK_ARCHITECTURE_NEW_NETWORK_ARCHITECTURE = 'NEW_NETWORK_ARCHITECTURE';
  
  public const SQL_NETWORK_ARCHITECTURE_OLD_NETWORK_ARCHITECTURE = 'OLD_NETWORK_ARCHITECTURE';
  
  public const STATE_SQL_INSTANCE_STATE_UNSPECIFIED = 'SQL_INSTANCE_STATE_UNSPECIFIED';
  
  public const STATE_RUNNABLE = 'RUNNABLE';
  
  public const STATE_SUSPENDED = 'SUSPENDED';
  
  public const STATE_PENDING_DELETE = 'PENDING_DELETE';
  
  public const STATE_PENDING_CREATE = 'PENDING_CREATE';
  
  public const STATE_MAINTENANCE = 'MAINTENANCE';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_ONLINE_MAINTENANCE = 'ONLINE_MAINTENANCE';
  
  public const STATE_REPAIRING = 'REPAIRING';
  protected $collection_key = 'upgradableDatabaseVersions';
  
  public $availableMaintenanceVersions;
  
  public $backendType;
  
  public $connectionName;
  
  public $createTime;
  
  public $currentDiskSize;
  
  public $databaseInstalledVersion;
  
  public $databaseVersion;
  protected $diskEncryptionConfigurationType = DiskEncryptionConfiguration::class;
  protected $diskEncryptionConfigurationDataType = '';
  protected $diskEncryptionStatusType = DiskEncryptionStatus::class;
  protected $diskEncryptionStatusDataType = '';
  
  public $dnsName;
  protected $dnsNamesType = DnsNameMapping::class;
  protected $dnsNamesDataType = 'array';
  
  public $etag;
  protected $failoverReplicaType = DatabaseInstanceFailoverReplica::class;
  protected $failoverReplicaDataType = '';
  
  public $gceZone;
  protected $geminiConfigType = GeminiInstanceConfig::class;
  protected $geminiConfigDataType = '';
  
  public $includeReplicasForMajorVersionUpgrade;
  
  public $instanceType;
  protected $ipAddressesType = IpMapping::class;
  protected $ipAddressesDataType = 'array';
  
  public $ipv6Address;
  
  public $kind;
  
  public $maintenanceVersion;
  
  public $masterInstanceName;
  
  public $maxDiskSize;
  
  public $name;
  
  public $nodeCount;
  protected $nodesType = PoolNodeConfig::class;
  protected $nodesDataType = 'array';
  protected $onPremisesConfigurationType = OnPremisesConfiguration::class;
  protected $onPremisesConfigurationDataType = '';
  protected $outOfDiskReportType = SqlOutOfDiskReport::class;
  protected $outOfDiskReportDataType = '';
  
  public $primaryDnsName;
  
  public $project;
  
  public $pscServiceAttachmentLink;
  
  public $region;
  protected $replicaConfigurationType = ReplicaConfiguration::class;
  protected $replicaConfigurationDataType = '';
  
  public $replicaNames;
  protected $replicationClusterType = ReplicationCluster::class;
  protected $replicationClusterDataType = '';
  
  public $rootPassword;
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  protected $scheduledMaintenanceType = SqlScheduledMaintenance::class;
  protected $scheduledMaintenanceDataType = '';
  
  public $secondaryGceZone;
  
  public $selfLink;
  protected $serverCaCertType = SslCert::class;
  protected $serverCaCertDataType = '';
  
  public $serviceAccountEmailAddress;
  protected $settingsType = Settings::class;
  protected $settingsDataType = '';
  
  public $sqlNetworkArchitecture;
  
  public $state;
  
  public $suspensionReason;
  
  public $switchTransactionLogsToCloudStorageEnabled;
  
  public $tags;
  protected $upgradableDatabaseVersionsType = AvailableDatabaseVersion::class;
  protected $upgradableDatabaseVersionsDataType = 'array';
  
  public $writeEndpoint;

  
  public function setAvailableMaintenanceVersions($availableMaintenanceVersions)
  {
    $this->availableMaintenanceVersions = $availableMaintenanceVersions;
  }
  
  public function getAvailableMaintenanceVersions()
  {
    return $this->availableMaintenanceVersions;
  }
  
  public function setBackendType($backendType)
  {
    $this->backendType = $backendType;
  }
  
  public function getBackendType()
  {
    return $this->backendType;
  }
  
  public function setConnectionName($connectionName)
  {
    $this->connectionName = $connectionName;
  }
  
  public function getConnectionName()
  {
    return $this->connectionName;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCurrentDiskSize($currentDiskSize)
  {
    $this->currentDiskSize = $currentDiskSize;
  }
  
  public function getCurrentDiskSize()
  {
    return $this->currentDiskSize;
  }
  
  public function setDatabaseInstalledVersion($databaseInstalledVersion)
  {
    $this->databaseInstalledVersion = $databaseInstalledVersion;
  }
  
  public function getDatabaseInstalledVersion()
  {
    return $this->databaseInstalledVersion;
  }
  
  public function setDatabaseVersion($databaseVersion)
  {
    $this->databaseVersion = $databaseVersion;
  }
  
  public function getDatabaseVersion()
  {
    return $this->databaseVersion;
  }
  
  public function setDiskEncryptionConfiguration(DiskEncryptionConfiguration $diskEncryptionConfiguration)
  {
    $this->diskEncryptionConfiguration = $diskEncryptionConfiguration;
  }
  
  public function getDiskEncryptionConfiguration()
  {
    return $this->diskEncryptionConfiguration;
  }
  
  public function setDiskEncryptionStatus(DiskEncryptionStatus $diskEncryptionStatus)
  {
    $this->diskEncryptionStatus = $diskEncryptionStatus;
  }
  
  public function getDiskEncryptionStatus()
  {
    return $this->diskEncryptionStatus;
  }
  
  public function setDnsName($dnsName)
  {
    $this->dnsName = $dnsName;
  }
  
  public function getDnsName()
  {
    return $this->dnsName;
  }
  
  public function setDnsNames($dnsNames)
  {
    $this->dnsNames = $dnsNames;
  }
  
  public function getDnsNames()
  {
    return $this->dnsNames;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setFailoverReplica(DatabaseInstanceFailoverReplica $failoverReplica)
  {
    $this->failoverReplica = $failoverReplica;
  }
  
  public function getFailoverReplica()
  {
    return $this->failoverReplica;
  }
  
  public function setGceZone($gceZone)
  {
    $this->gceZone = $gceZone;
  }
  
  public function getGceZone()
  {
    return $this->gceZone;
  }
  
  public function setGeminiConfig(GeminiInstanceConfig $geminiConfig)
  {
    $this->geminiConfig = $geminiConfig;
  }
  
  public function getGeminiConfig()
  {
    return $this->geminiConfig;
  }
  
  public function setIncludeReplicasForMajorVersionUpgrade($includeReplicasForMajorVersionUpgrade)
  {
    $this->includeReplicasForMajorVersionUpgrade = $includeReplicasForMajorVersionUpgrade;
  }
  
  public function getIncludeReplicasForMajorVersionUpgrade()
  {
    return $this->includeReplicasForMajorVersionUpgrade;
  }
  
  public function setInstanceType($instanceType)
  {
    $this->instanceType = $instanceType;
  }
  
  public function getInstanceType()
  {
    return $this->instanceType;
  }
  
  public function setIpAddresses($ipAddresses)
  {
    $this->ipAddresses = $ipAddresses;
  }
  
  public function getIpAddresses()
  {
    return $this->ipAddresses;
  }
  
  public function setIpv6Address($ipv6Address)
  {
    $this->ipv6Address = $ipv6Address;
  }
  
  public function getIpv6Address()
  {
    return $this->ipv6Address;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMaintenanceVersion($maintenanceVersion)
  {
    $this->maintenanceVersion = $maintenanceVersion;
  }
  
  public function getMaintenanceVersion()
  {
    return $this->maintenanceVersion;
  }
  
  public function setMasterInstanceName($masterInstanceName)
  {
    $this->masterInstanceName = $masterInstanceName;
  }
  
  public function getMasterInstanceName()
  {
    return $this->masterInstanceName;
  }
  
  public function setMaxDiskSize($maxDiskSize)
  {
    $this->maxDiskSize = $maxDiskSize;
  }
  
  public function getMaxDiskSize()
  {
    return $this->maxDiskSize;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNodeCount($nodeCount)
  {
    $this->nodeCount = $nodeCount;
  }
  
  public function getNodeCount()
  {
    return $this->nodeCount;
  }
  
  public function setNodes($nodes)
  {
    $this->nodes = $nodes;
  }
  
  public function getNodes()
  {
    return $this->nodes;
  }
  
  public function setOnPremisesConfiguration(OnPremisesConfiguration $onPremisesConfiguration)
  {
    $this->onPremisesConfiguration = $onPremisesConfiguration;
  }
  
  public function getOnPremisesConfiguration()
  {
    return $this->onPremisesConfiguration;
  }
  
  public function setOutOfDiskReport(SqlOutOfDiskReport $outOfDiskReport)
  {
    $this->outOfDiskReport = $outOfDiskReport;
  }
  
  public function getOutOfDiskReport()
  {
    return $this->outOfDiskReport;
  }
  
  public function setPrimaryDnsName($primaryDnsName)
  {
    $this->primaryDnsName = $primaryDnsName;
  }
  
  public function getPrimaryDnsName()
  {
    return $this->primaryDnsName;
  }
  
  public function setProject($project)
  {
    $this->project = $project;
  }
  
  public function getProject()
  {
    return $this->project;
  }
  
  public function setPscServiceAttachmentLink($pscServiceAttachmentLink)
  {
    $this->pscServiceAttachmentLink = $pscServiceAttachmentLink;
  }
  
  public function getPscServiceAttachmentLink()
  {
    return $this->pscServiceAttachmentLink;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setReplicaConfiguration(ReplicaConfiguration $replicaConfiguration)
  {
    $this->replicaConfiguration = $replicaConfiguration;
  }
  
  public function getReplicaConfiguration()
  {
    return $this->replicaConfiguration;
  }
  
  public function setReplicaNames($replicaNames)
  {
    $this->replicaNames = $replicaNames;
  }
  
  public function getReplicaNames()
  {
    return $this->replicaNames;
  }
  
  public function setReplicationCluster(ReplicationCluster $replicationCluster)
  {
    $this->replicationCluster = $replicationCluster;
  }
  
  public function getReplicationCluster()
  {
    return $this->replicationCluster;
  }
  
  public function setRootPassword($rootPassword)
  {
    $this->rootPassword = $rootPassword;
  }
  
  public function getRootPassword()
  {
    return $this->rootPassword;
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
  
  public function setScheduledMaintenance(SqlScheduledMaintenance $scheduledMaintenance)
  {
    $this->scheduledMaintenance = $scheduledMaintenance;
  }
  
  public function getScheduledMaintenance()
  {
    return $this->scheduledMaintenance;
  }
  
  public function setSecondaryGceZone($secondaryGceZone)
  {
    $this->secondaryGceZone = $secondaryGceZone;
  }
  
  public function getSecondaryGceZone()
  {
    return $this->secondaryGceZone;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setServerCaCert(SslCert $serverCaCert)
  {
    $this->serverCaCert = $serverCaCert;
  }
  
  public function getServerCaCert()
  {
    return $this->serverCaCert;
  }
  
  public function setServiceAccountEmailAddress($serviceAccountEmailAddress)
  {
    $this->serviceAccountEmailAddress = $serviceAccountEmailAddress;
  }
  
  public function getServiceAccountEmailAddress()
  {
    return $this->serviceAccountEmailAddress;
  }
  
  public function setSettings(Settings $settings)
  {
    $this->settings = $settings;
  }
  
  public function getSettings()
  {
    return $this->settings;
  }
  
  public function setSqlNetworkArchitecture($sqlNetworkArchitecture)
  {
    $this->sqlNetworkArchitecture = $sqlNetworkArchitecture;
  }
  
  public function getSqlNetworkArchitecture()
  {
    return $this->sqlNetworkArchitecture;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setSuspensionReason($suspensionReason)
  {
    $this->suspensionReason = $suspensionReason;
  }
  
  public function getSuspensionReason()
  {
    return $this->suspensionReason;
  }
  
  public function setSwitchTransactionLogsToCloudStorageEnabled($switchTransactionLogsToCloudStorageEnabled)
  {
    $this->switchTransactionLogsToCloudStorageEnabled = $switchTransactionLogsToCloudStorageEnabled;
  }
  
  public function getSwitchTransactionLogsToCloudStorageEnabled()
  {
    return $this->switchTransactionLogsToCloudStorageEnabled;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
  
  public function setUpgradableDatabaseVersions($upgradableDatabaseVersions)
  {
    $this->upgradableDatabaseVersions = $upgradableDatabaseVersions;
  }
  
  public function getUpgradableDatabaseVersions()
  {
    return $this->upgradableDatabaseVersions;
  }
  
  public function setWriteEndpoint($writeEndpoint)
  {
    $this->writeEndpoint = $writeEndpoint;
  }
  
  public function getWriteEndpoint()
  {
    return $this->writeEndpoint;
  }
}


class_alias(DatabaseInstance::class, 'Google_Service_SQLAdmin_DatabaseInstance');

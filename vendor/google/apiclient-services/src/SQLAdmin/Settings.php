<?php


namespace Google\Service\SQLAdmin;

class Settings extends \Google\Collection
{
  
  public const ACTIVATION_POLICY_SQL_ACTIVATION_POLICY_UNSPECIFIED = 'SQL_ACTIVATION_POLICY_UNSPECIFIED';
  
  public const ACTIVATION_POLICY_ALWAYS = 'ALWAYS';
  
  public const ACTIVATION_POLICY_NEVER = 'NEVER';
  
  public const ACTIVATION_POLICY_ON_DEMAND = 'ON_DEMAND';
  
  public const AVAILABILITY_TYPE_SQL_AVAILABILITY_TYPE_UNSPECIFIED = 'SQL_AVAILABILITY_TYPE_UNSPECIFIED';
  
  public const AVAILABILITY_TYPE_ZONAL = 'ZONAL';
  
  public const AVAILABILITY_TYPE_REGIONAL = 'REGIONAL';
  
  public const CONNECTOR_ENFORCEMENT_CONNECTOR_ENFORCEMENT_UNSPECIFIED = 'CONNECTOR_ENFORCEMENT_UNSPECIFIED';
  
  public const CONNECTOR_ENFORCEMENT_NOT_REQUIRED = 'NOT_REQUIRED';
  
  public const CONNECTOR_ENFORCEMENT_REQUIRED = 'REQUIRED';
  
  public const DATA_API_ACCESS_DATA_API_ACCESS_UNSPECIFIED = 'DATA_API_ACCESS_UNSPECIFIED';
  
  public const DATA_API_ACCESS_DISALLOW_DATA_API = 'DISALLOW_DATA_API';
  
  public const DATA_API_ACCESS_ALLOW_DATA_API = 'ALLOW_DATA_API';
  
  public const DATA_DISK_TYPE_SQL_DATA_DISK_TYPE_UNSPECIFIED = 'SQL_DATA_DISK_TYPE_UNSPECIFIED';
  
  public const DATA_DISK_TYPE_PD_SSD = 'PD_SSD';
  
  public const DATA_DISK_TYPE_PD_HDD = 'PD_HDD';
  
  public const DATA_DISK_TYPE_OBSOLETE_LOCAL_SSD = 'OBSOLETE_LOCAL_SSD';
  
  public const DATA_DISK_TYPE_HYPERDISK_BALANCED = 'HYPERDISK_BALANCED';
  
  public const EDITION_EDITION_UNSPECIFIED = 'EDITION_UNSPECIFIED';
  
  public const EDITION_ENTERPRISE = 'ENTERPRISE';
  
  public const EDITION_ENTERPRISE_PLUS = 'ENTERPRISE_PLUS';
  
  public const PRICING_PLAN_SQL_PRICING_PLAN_UNSPECIFIED = 'SQL_PRICING_PLAN_UNSPECIFIED';
  
  public const PRICING_PLAN_PACKAGE = 'PACKAGE';
  
  public const PRICING_PLAN_PER_USE = 'PER_USE';
  
  public const REPLICATION_TYPE_SQL_REPLICATION_TYPE_UNSPECIFIED = 'SQL_REPLICATION_TYPE_UNSPECIFIED';
  
  public const REPLICATION_TYPE_SYNCHRONOUS = 'SYNCHRONOUS';
  
  public const REPLICATION_TYPE_ASYNCHRONOUS = 'ASYNCHRONOUS';
  protected $collection_key = 'denyMaintenancePeriods';
  
  public $activationPolicy;
  protected $activeDirectoryConfigType = SqlActiveDirectoryConfig::class;
  protected $activeDirectoryConfigDataType = '';
  protected $advancedMachineFeaturesType = AdvancedMachineFeatures::class;
  protected $advancedMachineFeaturesDataType = '';
  
  public $authorizedGaeApplications;
  
  public $autoUpgradeEnabled;
  
  public $availabilityType;
  protected $backupConfigurationType = BackupConfiguration::class;
  protected $backupConfigurationDataType = '';
  
  public $collation;
  protected $connectionPoolConfigType = ConnectionPoolConfig::class;
  protected $connectionPoolConfigDataType = '';
  
  public $connectorEnforcement;
  
  public $crashSafeReplicationEnabled;
  
  public $dataApiAccess;
  protected $dataCacheConfigType = DataCacheConfig::class;
  protected $dataCacheConfigDataType = '';
  
  public $dataDiskProvisionedIops;
  
  public $dataDiskProvisionedThroughput;
  
  public $dataDiskSizeGb;
  
  public $dataDiskType;
  protected $databaseFlagsType = DatabaseFlags::class;
  protected $databaseFlagsDataType = 'array';
  
  public $databaseReplicationEnabled;
  
  public $deletionProtectionEnabled;
  protected $denyMaintenancePeriodsType = DenyMaintenancePeriod::class;
  protected $denyMaintenancePeriodsDataType = 'array';
  
  public $edition;
  
  public $enableDataplexIntegration;
  
  public $enableGoogleMlIntegration;
  protected $entraidConfigType = SqlServerEntraIdConfig::class;
  protected $entraidConfigDataType = '';
  protected $finalBackupConfigType = FinalBackupConfig::class;
  protected $finalBackupConfigDataType = '';
  protected $insightsConfigType = InsightsConfig::class;
  protected $insightsConfigDataType = '';
  protected $ipConfigurationType = IpConfiguration::class;
  protected $ipConfigurationDataType = '';
  
  public $kind;
  protected $locationPreferenceType = LocationPreference::class;
  protected $locationPreferenceDataType = '';
  protected $maintenanceWindowType = MaintenanceWindow::class;
  protected $maintenanceWindowDataType = '';
  protected $passwordValidationPolicyType = PasswordValidationPolicy::class;
  protected $passwordValidationPolicyDataType = '';
  protected $performanceCaptureConfigType = PerformanceCaptureConfig::class;
  protected $performanceCaptureConfigDataType = '';
  
  public $pricingPlan;
  protected $readPoolAutoScaleConfigType = ReadPoolAutoScaleConfig::class;
  protected $readPoolAutoScaleConfigDataType = '';
  
  public $replicationLagMaxSeconds;
  
  public $replicationType;
  
  public $retainBackupsOnDelete;
  
  public $settingsVersion;
  protected $sqlServerAuditConfigType = SqlServerAuditConfig::class;
  protected $sqlServerAuditConfigDataType = '';
  
  public $storageAutoResize;
  
  public $storageAutoResizeLimit;
  
  public $tier;
  
  public $timeZone;
  
  public $userLabels;

  
  public function setActivationPolicy($activationPolicy)
  {
    $this->activationPolicy = $activationPolicy;
  }
  
  public function getActivationPolicy()
  {
    return $this->activationPolicy;
  }
  
  public function setActiveDirectoryConfig(SqlActiveDirectoryConfig $activeDirectoryConfig)
  {
    $this->activeDirectoryConfig = $activeDirectoryConfig;
  }
  
  public function getActiveDirectoryConfig()
  {
    return $this->activeDirectoryConfig;
  }
  
  public function setAdvancedMachineFeatures(AdvancedMachineFeatures $advancedMachineFeatures)
  {
    $this->advancedMachineFeatures = $advancedMachineFeatures;
  }
  
  public function getAdvancedMachineFeatures()
  {
    return $this->advancedMachineFeatures;
  }
  
  public function setAuthorizedGaeApplications($authorizedGaeApplications)
  {
    $this->authorizedGaeApplications = $authorizedGaeApplications;
  }
  
  public function getAuthorizedGaeApplications()
  {
    return $this->authorizedGaeApplications;
  }
  
  public function setAutoUpgradeEnabled($autoUpgradeEnabled)
  {
    $this->autoUpgradeEnabled = $autoUpgradeEnabled;
  }
  
  public function getAutoUpgradeEnabled()
  {
    return $this->autoUpgradeEnabled;
  }
  
  public function setAvailabilityType($availabilityType)
  {
    $this->availabilityType = $availabilityType;
  }
  
  public function getAvailabilityType()
  {
    return $this->availabilityType;
  }
  
  public function setBackupConfiguration(BackupConfiguration $backupConfiguration)
  {
    $this->backupConfiguration = $backupConfiguration;
  }
  
  public function getBackupConfiguration()
  {
    return $this->backupConfiguration;
  }
  
  public function setCollation($collation)
  {
    $this->collation = $collation;
  }
  
  public function getCollation()
  {
    return $this->collation;
  }
  
  public function setConnectionPoolConfig(ConnectionPoolConfig $connectionPoolConfig)
  {
    $this->connectionPoolConfig = $connectionPoolConfig;
  }
  
  public function getConnectionPoolConfig()
  {
    return $this->connectionPoolConfig;
  }
  
  public function setConnectorEnforcement($connectorEnforcement)
  {
    $this->connectorEnforcement = $connectorEnforcement;
  }
  
  public function getConnectorEnforcement()
  {
    return $this->connectorEnforcement;
  }
  
  public function setCrashSafeReplicationEnabled($crashSafeReplicationEnabled)
  {
    $this->crashSafeReplicationEnabled = $crashSafeReplicationEnabled;
  }
  
  public function getCrashSafeReplicationEnabled()
  {
    return $this->crashSafeReplicationEnabled;
  }
  
  public function setDataApiAccess($dataApiAccess)
  {
    $this->dataApiAccess = $dataApiAccess;
  }
  
  public function getDataApiAccess()
  {
    return $this->dataApiAccess;
  }
  
  public function setDataCacheConfig(DataCacheConfig $dataCacheConfig)
  {
    $this->dataCacheConfig = $dataCacheConfig;
  }
  
  public function getDataCacheConfig()
  {
    return $this->dataCacheConfig;
  }
  
  public function setDataDiskProvisionedIops($dataDiskProvisionedIops)
  {
    $this->dataDiskProvisionedIops = $dataDiskProvisionedIops;
  }
  
  public function getDataDiskProvisionedIops()
  {
    return $this->dataDiskProvisionedIops;
  }
  
  public function setDataDiskProvisionedThroughput($dataDiskProvisionedThroughput)
  {
    $this->dataDiskProvisionedThroughput = $dataDiskProvisionedThroughput;
  }
  
  public function getDataDiskProvisionedThroughput()
  {
    return $this->dataDiskProvisionedThroughput;
  }
  
  public function setDataDiskSizeGb($dataDiskSizeGb)
  {
    $this->dataDiskSizeGb = $dataDiskSizeGb;
  }
  
  public function getDataDiskSizeGb()
  {
    return $this->dataDiskSizeGb;
  }
  
  public function setDataDiskType($dataDiskType)
  {
    $this->dataDiskType = $dataDiskType;
  }
  
  public function getDataDiskType()
  {
    return $this->dataDiskType;
  }
  
  public function setDatabaseFlags($databaseFlags)
  {
    $this->databaseFlags = $databaseFlags;
  }
  
  public function getDatabaseFlags()
  {
    return $this->databaseFlags;
  }
  
  public function setDatabaseReplicationEnabled($databaseReplicationEnabled)
  {
    $this->databaseReplicationEnabled = $databaseReplicationEnabled;
  }
  
  public function getDatabaseReplicationEnabled()
  {
    return $this->databaseReplicationEnabled;
  }
  
  public function setDeletionProtectionEnabled($deletionProtectionEnabled)
  {
    $this->deletionProtectionEnabled = $deletionProtectionEnabled;
  }
  
  public function getDeletionProtectionEnabled()
  {
    return $this->deletionProtectionEnabled;
  }
  
  public function setDenyMaintenancePeriods($denyMaintenancePeriods)
  {
    $this->denyMaintenancePeriods = $denyMaintenancePeriods;
  }
  
  public function getDenyMaintenancePeriods()
  {
    return $this->denyMaintenancePeriods;
  }
  
  public function setEdition($edition)
  {
    $this->edition = $edition;
  }
  
  public function getEdition()
  {
    return $this->edition;
  }
  
  public function setEnableDataplexIntegration($enableDataplexIntegration)
  {
    $this->enableDataplexIntegration = $enableDataplexIntegration;
  }
  
  public function getEnableDataplexIntegration()
  {
    return $this->enableDataplexIntegration;
  }
  
  public function setEnableGoogleMlIntegration($enableGoogleMlIntegration)
  {
    $this->enableGoogleMlIntegration = $enableGoogleMlIntegration;
  }
  
  public function getEnableGoogleMlIntegration()
  {
    return $this->enableGoogleMlIntegration;
  }
  
  public function setEntraidConfig(SqlServerEntraIdConfig $entraidConfig)
  {
    $this->entraidConfig = $entraidConfig;
  }
  
  public function getEntraidConfig()
  {
    return $this->entraidConfig;
  }
  
  public function setFinalBackupConfig(FinalBackupConfig $finalBackupConfig)
  {
    $this->finalBackupConfig = $finalBackupConfig;
  }
  
  public function getFinalBackupConfig()
  {
    return $this->finalBackupConfig;
  }
  
  public function setInsightsConfig(InsightsConfig $insightsConfig)
  {
    $this->insightsConfig = $insightsConfig;
  }
  
  public function getInsightsConfig()
  {
    return $this->insightsConfig;
  }
  
  public function setIpConfiguration(IpConfiguration $ipConfiguration)
  {
    $this->ipConfiguration = $ipConfiguration;
  }
  
  public function getIpConfiguration()
  {
    return $this->ipConfiguration;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLocationPreference(LocationPreference $locationPreference)
  {
    $this->locationPreference = $locationPreference;
  }
  
  public function getLocationPreference()
  {
    return $this->locationPreference;
  }
  
  public function setMaintenanceWindow(MaintenanceWindow $maintenanceWindow)
  {
    $this->maintenanceWindow = $maintenanceWindow;
  }
  
  public function getMaintenanceWindow()
  {
    return $this->maintenanceWindow;
  }
  
  public function setPasswordValidationPolicy(PasswordValidationPolicy $passwordValidationPolicy)
  {
    $this->passwordValidationPolicy = $passwordValidationPolicy;
  }
  
  public function getPasswordValidationPolicy()
  {
    return $this->passwordValidationPolicy;
  }
  
  public function setPerformanceCaptureConfig(PerformanceCaptureConfig $performanceCaptureConfig)
  {
    $this->performanceCaptureConfig = $performanceCaptureConfig;
  }
  
  public function getPerformanceCaptureConfig()
  {
    return $this->performanceCaptureConfig;
  }
  
  public function setPricingPlan($pricingPlan)
  {
    $this->pricingPlan = $pricingPlan;
  }
  
  public function getPricingPlan()
  {
    return $this->pricingPlan;
  }
  
  public function setReadPoolAutoScaleConfig(ReadPoolAutoScaleConfig $readPoolAutoScaleConfig)
  {
    $this->readPoolAutoScaleConfig = $readPoolAutoScaleConfig;
  }
  
  public function getReadPoolAutoScaleConfig()
  {
    return $this->readPoolAutoScaleConfig;
  }
  
  public function setReplicationLagMaxSeconds($replicationLagMaxSeconds)
  {
    $this->replicationLagMaxSeconds = $replicationLagMaxSeconds;
  }
  
  public function getReplicationLagMaxSeconds()
  {
    return $this->replicationLagMaxSeconds;
  }
  
  public function setReplicationType($replicationType)
  {
    $this->replicationType = $replicationType;
  }
  
  public function getReplicationType()
  {
    return $this->replicationType;
  }
  
  public function setRetainBackupsOnDelete($retainBackupsOnDelete)
  {
    $this->retainBackupsOnDelete = $retainBackupsOnDelete;
  }
  
  public function getRetainBackupsOnDelete()
  {
    return $this->retainBackupsOnDelete;
  }
  
  public function setSettingsVersion($settingsVersion)
  {
    $this->settingsVersion = $settingsVersion;
  }
  
  public function getSettingsVersion()
  {
    return $this->settingsVersion;
  }
  
  public function setSqlServerAuditConfig(SqlServerAuditConfig $sqlServerAuditConfig)
  {
    $this->sqlServerAuditConfig = $sqlServerAuditConfig;
  }
  
  public function getSqlServerAuditConfig()
  {
    return $this->sqlServerAuditConfig;
  }
  
  public function setStorageAutoResize($storageAutoResize)
  {
    $this->storageAutoResize = $storageAutoResize;
  }
  
  public function getStorageAutoResize()
  {
    return $this->storageAutoResize;
  }
  
  public function setStorageAutoResizeLimit($storageAutoResizeLimit)
  {
    $this->storageAutoResizeLimit = $storageAutoResizeLimit;
  }
  
  public function getStorageAutoResizeLimit()
  {
    return $this->storageAutoResizeLimit;
  }
  
  public function setTier($tier)
  {
    $this->tier = $tier;
  }
  
  public function getTier()
  {
    return $this->tier;
  }
  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
  
  public function setUserLabels($userLabels)
  {
    $this->userLabels = $userLabels;
  }
  
  public function getUserLabels()
  {
    return $this->userLabels;
  }
}


class_alias(Settings::class, 'Google_Service_SQLAdmin_Settings');

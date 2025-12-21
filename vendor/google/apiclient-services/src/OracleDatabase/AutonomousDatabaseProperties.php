<?php


namespace Google\Service\OracleDatabase;

class AutonomousDatabaseProperties extends \Google\Collection
{
  
  public const DATA_SAFE_STATE_DATA_SAFE_STATE_UNSPECIFIED = 'DATA_SAFE_STATE_UNSPECIFIED';
  
  public const DATA_SAFE_STATE_REGISTERING = 'REGISTERING';
  
  public const DATA_SAFE_STATE_REGISTERED = 'REGISTERED';
  
  public const DATA_SAFE_STATE_DEREGISTERING = 'DEREGISTERING';
  
  public const DATA_SAFE_STATE_NOT_REGISTERED = 'NOT_REGISTERED';
  
  public const DATA_SAFE_STATE_FAILED = 'FAILED';
  
  public const DATABASE_MANAGEMENT_STATE_DATABASE_MANAGEMENT_STATE_UNSPECIFIED = 'DATABASE_MANAGEMENT_STATE_UNSPECIFIED';
  
  public const DATABASE_MANAGEMENT_STATE_ENABLING = 'ENABLING';
  
  public const DATABASE_MANAGEMENT_STATE_ENABLED = 'ENABLED';
  
  public const DATABASE_MANAGEMENT_STATE_DISABLING = 'DISABLING';
  
  public const DATABASE_MANAGEMENT_STATE_NOT_ENABLED = 'NOT_ENABLED';
  
  public const DATABASE_MANAGEMENT_STATE_FAILED_ENABLING = 'FAILED_ENABLING';
  
  public const DATABASE_MANAGEMENT_STATE_FAILED_DISABLING = 'FAILED_DISABLING';
  
  public const DB_EDITION_DATABASE_EDITION_UNSPECIFIED = 'DATABASE_EDITION_UNSPECIFIED';
  
  public const DB_EDITION_STANDARD_EDITION = 'STANDARD_EDITION';
  
  public const DB_EDITION_ENTERPRISE_EDITION = 'ENTERPRISE_EDITION';
  
  public const DB_WORKLOAD_DB_WORKLOAD_UNSPECIFIED = 'DB_WORKLOAD_UNSPECIFIED';
  
  public const DB_WORKLOAD_OLTP = 'OLTP';
  
  public const DB_WORKLOAD_DW = 'DW';
  
  public const DB_WORKLOAD_AJD = 'AJD';
  
  public const DB_WORKLOAD_APEX = 'APEX';
  
  public const LICENSE_TYPE_LICENSE_TYPE_UNSPECIFIED = 'LICENSE_TYPE_UNSPECIFIED';
  
  public const LICENSE_TYPE_LICENSE_INCLUDED = 'LICENSE_INCLUDED';
  
  public const LICENSE_TYPE_BRING_YOUR_OWN_LICENSE = 'BRING_YOUR_OWN_LICENSE';
  
  public const LOCAL_DISASTER_RECOVERY_TYPE_LOCAL_DISASTER_RECOVERY_TYPE_UNSPECIFIED = 'LOCAL_DISASTER_RECOVERY_TYPE_UNSPECIFIED';
  
  public const LOCAL_DISASTER_RECOVERY_TYPE_ADG = 'ADG';
  
  public const LOCAL_DISASTER_RECOVERY_TYPE_BACKUP_BASED = 'BACKUP_BASED';
  
  public const MAINTENANCE_SCHEDULE_TYPE_MAINTENANCE_SCHEDULE_TYPE_UNSPECIFIED = 'MAINTENANCE_SCHEDULE_TYPE_UNSPECIFIED';
  
  public const MAINTENANCE_SCHEDULE_TYPE_EARLY = 'EARLY';
  
  public const MAINTENANCE_SCHEDULE_TYPE_REGULAR = 'REGULAR';
  
  public const OPEN_MODE_OPEN_MODE_UNSPECIFIED = 'OPEN_MODE_UNSPECIFIED';
  
  public const OPEN_MODE_READ_ONLY = 'READ_ONLY';
  
  public const OPEN_MODE_READ_WRITE = 'READ_WRITE';
  
  public const OPERATIONS_INSIGHTS_STATE_OPERATIONS_INSIGHTS_STATE_UNSPECIFIED = 'OPERATIONS_INSIGHTS_STATE_UNSPECIFIED';
  
  public const OPERATIONS_INSIGHTS_STATE_ENABLING = 'ENABLING';
  
  public const OPERATIONS_INSIGHTS_STATE_ENABLED = 'ENABLED';
  
  public const OPERATIONS_INSIGHTS_STATE_DISABLING = 'DISABLING';
  
  public const OPERATIONS_INSIGHTS_STATE_NOT_ENABLED = 'NOT_ENABLED';
  
  public const OPERATIONS_INSIGHTS_STATE_FAILED_ENABLING = 'FAILED_ENABLING';
  
  public const OPERATIONS_INSIGHTS_STATE_FAILED_DISABLING = 'FAILED_DISABLING';
  
  public const PERMISSION_LEVEL_PERMISSION_LEVEL_UNSPECIFIED = 'PERMISSION_LEVEL_UNSPECIFIED';
  
  public const PERMISSION_LEVEL_RESTRICTED = 'RESTRICTED';
  
  public const PERMISSION_LEVEL_UNRESTRICTED = 'UNRESTRICTED';
  
  public const REFRESHABLE_MODE_REFRESHABLE_MODE_UNSPECIFIED = 'REFRESHABLE_MODE_UNSPECIFIED';
  
  public const REFRESHABLE_MODE_AUTOMATIC = 'AUTOMATIC';
  
  public const REFRESHABLE_MODE_MANUAL = 'MANUAL';
  
  public const REFRESHABLE_STATE_REFRESHABLE_STATE_UNSPECIFIED = 'REFRESHABLE_STATE_UNSPECIFIED';
  
  public const REFRESHABLE_STATE_REFRESHING = 'REFRESHING';
  
  public const REFRESHABLE_STATE_NOT_REFRESHING = 'NOT_REFRESHING';
  
  public const ROLE_ROLE_UNSPECIFIED = 'ROLE_UNSPECIFIED';
  
  public const ROLE_PRIMARY = 'PRIMARY';
  
  public const ROLE_STANDBY = 'STANDBY';
  
  public const ROLE_DISABLED_STANDBY = 'DISABLED_STANDBY';
  
  public const ROLE_BACKUP_COPY = 'BACKUP_COPY';
  
  public const ROLE_SNAPSHOT_STANDBY = 'SNAPSHOT_STANDBY';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PROVISIONING = 'PROVISIONING';
  
  public const STATE_AVAILABLE = 'AVAILABLE';
  
  public const STATE_STOPPING = 'STOPPING';
  
  public const STATE_STOPPED = 'STOPPED';
  
  public const STATE_STARTING = 'STARTING';
  
  public const STATE_TERMINATING = 'TERMINATING';
  
  public const STATE_TERMINATED = 'TERMINATED';
  
  public const STATE_UNAVAILABLE = 'UNAVAILABLE';
  
  public const STATE_RESTORE_IN_PROGRESS = 'RESTORE_IN_PROGRESS';
  
  public const STATE_RESTORE_FAILED = 'RESTORE_FAILED';
  
  public const STATE_BACKUP_IN_PROGRESS = 'BACKUP_IN_PROGRESS';
  
  public const STATE_SCALE_IN_PROGRESS = 'SCALE_IN_PROGRESS';
  
  public const STATE_AVAILABLE_NEEDS_ATTENTION = 'AVAILABLE_NEEDS_ATTENTION';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_MAINTENANCE_IN_PROGRESS = 'MAINTENANCE_IN_PROGRESS';
  
  public const STATE_RESTARTING = 'RESTARTING';
  
  public const STATE_RECREATING = 'RECREATING';
  
  public const STATE_ROLE_CHANGE_IN_PROGRESS = 'ROLE_CHANGE_IN_PROGRESS';
  
  public const STATE_UPGRADING = 'UPGRADING';
  
  public const STATE_INACCESSIBLE = 'INACCESSIBLE';
  
  public const STATE_STANDBY = 'STANDBY';
  protected $collection_key = 'supportedCloneRegions';
  
  public $actualUsedDataStorageSizeTb;
  
  public $allocatedStorageSizeTb;
  
  public $allowlistedIps;
  protected $apexDetailsType = AutonomousDatabaseApex::class;
  protected $apexDetailsDataType = '';
  
  public $arePrimaryAllowlistedIpsUsed;
  
  public $autonomousContainerDatabaseId;
  
  public $availableUpgradeVersions;
  
  public $backupRetentionPeriodDays;
  
  public $characterSet;
  
  public $computeCount;
  protected $connectionStringsType = AutonomousDatabaseConnectionStrings::class;
  protected $connectionStringsDataType = '';
  protected $connectionUrlsType = AutonomousDatabaseConnectionUrls::class;
  protected $connectionUrlsDataType = '';
  
  public $cpuCoreCount;
  protected $customerContactsType = CustomerContact::class;
  protected $customerContactsDataType = 'array';
  
  public $dataGuardRoleChangedTime;
  
  public $dataSafeState;
  
  public $dataStorageSizeGb;
  
  public $dataStorageSizeTb;
  
  public $databaseManagementState;
  
  public $dbEdition;
  
  public $dbVersion;
  
  public $dbWorkload;
  
  public $disasterRecoveryRoleChangedTime;
  protected $encryptionKeyType = EncryptionKey::class;
  protected $encryptionKeyDataType = '';
  protected $encryptionKeyHistoryEntriesType = EncryptionKeyHistoryEntry::class;
  protected $encryptionKeyHistoryEntriesDataType = 'array';
  
  public $failedDataRecoveryDuration;
  
  public $isAutoScalingEnabled;
  
  public $isLocalDataGuardEnabled;
  
  public $isStorageAutoScalingEnabled;
  
  public $licenseType;
  
  public $lifecycleDetails;
  
  public $localAdgAutoFailoverMaxDataLossLimit;
  
  public $localDisasterRecoveryType;
  protected $localStandbyDbType = AutonomousDatabaseStandbySummary::class;
  protected $localStandbyDbDataType = '';
  
  public $maintenanceBeginTime;
  
  public $maintenanceEndTime;
  
  public $maintenanceScheduleType;
  
  public $memoryPerOracleComputeUnitGbs;
  
  public $memoryTableGbs;
  
  public $mtlsConnectionRequired;
  
  public $nCharacterSet;
  
  public $nextLongTermBackupTime;
  
  public $ociUrl;
  
  public $ocid;
  
  public $openMode;
  
  public $operationsInsightsState;
  
  public $peerDbIds;
  
  public $permissionLevel;
  
  public $privateEndpoint;
  
  public $privateEndpointIp;
  
  public $privateEndpointLabel;
  
  public $refreshableMode;
  
  public $refreshableState;
  
  public $role;
  protected $scheduledOperationDetailsType = ScheduledOperationDetails::class;
  protected $scheduledOperationDetailsDataType = 'array';
  
  public $secretId;
  
  public $serviceAgentEmail;
  
  public $sqlWebDeveloperUrl;
  
  public $state;
  
  public $supportedCloneRegions;
  
  public $totalAutoBackupStorageSizeGbs;
  
  public $usedDataStorageSizeTbs;
  
  public $vaultId;

  public function setActualUsedDataStorageSizeTb($actualUsedDataStorageSizeTb)
  {
    $this->actualUsedDataStorageSizeTb = $actualUsedDataStorageSizeTb;
  }
  public function getActualUsedDataStorageSizeTb()
  {
    return $this->actualUsedDataStorageSizeTb;
  }
  public function setAllocatedStorageSizeTb($allocatedStorageSizeTb)
  {
    $this->allocatedStorageSizeTb = $allocatedStorageSizeTb;
  }
  public function getAllocatedStorageSizeTb()
  {
    return $this->allocatedStorageSizeTb;
  }
  
  public function setAllowlistedIps($allowlistedIps)
  {
    $this->allowlistedIps = $allowlistedIps;
  }
  
  public function getAllowlistedIps()
  {
    return $this->allowlistedIps;
  }
  
  public function setApexDetails(AutonomousDatabaseApex $apexDetails)
  {
    $this->apexDetails = $apexDetails;
  }
  
  public function getApexDetails()
  {
    return $this->apexDetails;
  }
  
  public function setArePrimaryAllowlistedIpsUsed($arePrimaryAllowlistedIpsUsed)
  {
    $this->arePrimaryAllowlistedIpsUsed = $arePrimaryAllowlistedIpsUsed;
  }
  
  public function getArePrimaryAllowlistedIpsUsed()
  {
    return $this->arePrimaryAllowlistedIpsUsed;
  }
  
  public function setAutonomousContainerDatabaseId($autonomousContainerDatabaseId)
  {
    $this->autonomousContainerDatabaseId = $autonomousContainerDatabaseId;
  }
  
  public function getAutonomousContainerDatabaseId()
  {
    return $this->autonomousContainerDatabaseId;
  }
  
  public function setAvailableUpgradeVersions($availableUpgradeVersions)
  {
    $this->availableUpgradeVersions = $availableUpgradeVersions;
  }
  
  public function getAvailableUpgradeVersions()
  {
    return $this->availableUpgradeVersions;
  }
  
  public function setBackupRetentionPeriodDays($backupRetentionPeriodDays)
  {
    $this->backupRetentionPeriodDays = $backupRetentionPeriodDays;
  }
  
  public function getBackupRetentionPeriodDays()
  {
    return $this->backupRetentionPeriodDays;
  }
  
  public function setCharacterSet($characterSet)
  {
    $this->characterSet = $characterSet;
  }
  
  public function getCharacterSet()
  {
    return $this->characterSet;
  }
  
  public function setComputeCount($computeCount)
  {
    $this->computeCount = $computeCount;
  }
  
  public function getComputeCount()
  {
    return $this->computeCount;
  }
  
  public function setConnectionStrings(AutonomousDatabaseConnectionStrings $connectionStrings)
  {
    $this->connectionStrings = $connectionStrings;
  }
  
  public function getConnectionStrings()
  {
    return $this->connectionStrings;
  }
  
  public function setConnectionUrls(AutonomousDatabaseConnectionUrls $connectionUrls)
  {
    $this->connectionUrls = $connectionUrls;
  }
  
  public function getConnectionUrls()
  {
    return $this->connectionUrls;
  }
  
  public function setCpuCoreCount($cpuCoreCount)
  {
    $this->cpuCoreCount = $cpuCoreCount;
  }
  
  public function getCpuCoreCount()
  {
    return $this->cpuCoreCount;
  }
  
  public function setCustomerContacts($customerContacts)
  {
    $this->customerContacts = $customerContacts;
  }
  
  public function getCustomerContacts()
  {
    return $this->customerContacts;
  }
  
  public function setDataGuardRoleChangedTime($dataGuardRoleChangedTime)
  {
    $this->dataGuardRoleChangedTime = $dataGuardRoleChangedTime;
  }
  
  public function getDataGuardRoleChangedTime()
  {
    return $this->dataGuardRoleChangedTime;
  }
  
  public function setDataSafeState($dataSafeState)
  {
    $this->dataSafeState = $dataSafeState;
  }
  
  public function getDataSafeState()
  {
    return $this->dataSafeState;
  }
  
  public function setDataStorageSizeGb($dataStorageSizeGb)
  {
    $this->dataStorageSizeGb = $dataStorageSizeGb;
  }
  
  public function getDataStorageSizeGb()
  {
    return $this->dataStorageSizeGb;
  }
  
  public function setDataStorageSizeTb($dataStorageSizeTb)
  {
    $this->dataStorageSizeTb = $dataStorageSizeTb;
  }
  
  public function getDataStorageSizeTb()
  {
    return $this->dataStorageSizeTb;
  }
  
  public function setDatabaseManagementState($databaseManagementState)
  {
    $this->databaseManagementState = $databaseManagementState;
  }
  
  public function getDatabaseManagementState()
  {
    return $this->databaseManagementState;
  }
  
  public function setDbEdition($dbEdition)
  {
    $this->dbEdition = $dbEdition;
  }
  
  public function getDbEdition()
  {
    return $this->dbEdition;
  }
  
  public function setDbVersion($dbVersion)
  {
    $this->dbVersion = $dbVersion;
  }
  
  public function getDbVersion()
  {
    return $this->dbVersion;
  }
  
  public function setDbWorkload($dbWorkload)
  {
    $this->dbWorkload = $dbWorkload;
  }
  
  public function getDbWorkload()
  {
    return $this->dbWorkload;
  }
  
  public function setDisasterRecoveryRoleChangedTime($disasterRecoveryRoleChangedTime)
  {
    $this->disasterRecoveryRoleChangedTime = $disasterRecoveryRoleChangedTime;
  }
  
  public function getDisasterRecoveryRoleChangedTime()
  {
    return $this->disasterRecoveryRoleChangedTime;
  }
  
  public function setEncryptionKey(EncryptionKey $encryptionKey)
  {
    $this->encryptionKey = $encryptionKey;
  }
  
  public function getEncryptionKey()
  {
    return $this->encryptionKey;
  }
  
  public function setEncryptionKeyHistoryEntries($encryptionKeyHistoryEntries)
  {
    $this->encryptionKeyHistoryEntries = $encryptionKeyHistoryEntries;
  }
  
  public function getEncryptionKeyHistoryEntries()
  {
    return $this->encryptionKeyHistoryEntries;
  }
  
  public function setFailedDataRecoveryDuration($failedDataRecoveryDuration)
  {
    $this->failedDataRecoveryDuration = $failedDataRecoveryDuration;
  }
  
  public function getFailedDataRecoveryDuration()
  {
    return $this->failedDataRecoveryDuration;
  }
  
  public function setIsAutoScalingEnabled($isAutoScalingEnabled)
  {
    $this->isAutoScalingEnabled = $isAutoScalingEnabled;
  }
  
  public function getIsAutoScalingEnabled()
  {
    return $this->isAutoScalingEnabled;
  }
  
  public function setIsLocalDataGuardEnabled($isLocalDataGuardEnabled)
  {
    $this->isLocalDataGuardEnabled = $isLocalDataGuardEnabled;
  }
  
  public function getIsLocalDataGuardEnabled()
  {
    return $this->isLocalDataGuardEnabled;
  }
  
  public function setIsStorageAutoScalingEnabled($isStorageAutoScalingEnabled)
  {
    $this->isStorageAutoScalingEnabled = $isStorageAutoScalingEnabled;
  }
  
  public function getIsStorageAutoScalingEnabled()
  {
    return $this->isStorageAutoScalingEnabled;
  }
  
  public function setLicenseType($licenseType)
  {
    $this->licenseType = $licenseType;
  }
  
  public function getLicenseType()
  {
    return $this->licenseType;
  }
  
  public function setLifecycleDetails($lifecycleDetails)
  {
    $this->lifecycleDetails = $lifecycleDetails;
  }
  
  public function getLifecycleDetails()
  {
    return $this->lifecycleDetails;
  }
  
  public function setLocalAdgAutoFailoverMaxDataLossLimit($localAdgAutoFailoverMaxDataLossLimit)
  {
    $this->localAdgAutoFailoverMaxDataLossLimit = $localAdgAutoFailoverMaxDataLossLimit;
  }
  
  public function getLocalAdgAutoFailoverMaxDataLossLimit()
  {
    return $this->localAdgAutoFailoverMaxDataLossLimit;
  }
  
  public function setLocalDisasterRecoveryType($localDisasterRecoveryType)
  {
    $this->localDisasterRecoveryType = $localDisasterRecoveryType;
  }
  
  public function getLocalDisasterRecoveryType()
  {
    return $this->localDisasterRecoveryType;
  }
  
  public function setLocalStandbyDb(AutonomousDatabaseStandbySummary $localStandbyDb)
  {
    $this->localStandbyDb = $localStandbyDb;
  }
  
  public function getLocalStandbyDb()
  {
    return $this->localStandbyDb;
  }
  
  public function setMaintenanceBeginTime($maintenanceBeginTime)
  {
    $this->maintenanceBeginTime = $maintenanceBeginTime;
  }
  
  public function getMaintenanceBeginTime()
  {
    return $this->maintenanceBeginTime;
  }
  
  public function setMaintenanceEndTime($maintenanceEndTime)
  {
    $this->maintenanceEndTime = $maintenanceEndTime;
  }
  
  public function getMaintenanceEndTime()
  {
    return $this->maintenanceEndTime;
  }
  
  public function setMaintenanceScheduleType($maintenanceScheduleType)
  {
    $this->maintenanceScheduleType = $maintenanceScheduleType;
  }
  
  public function getMaintenanceScheduleType()
  {
    return $this->maintenanceScheduleType;
  }
  
  public function setMemoryPerOracleComputeUnitGbs($memoryPerOracleComputeUnitGbs)
  {
    $this->memoryPerOracleComputeUnitGbs = $memoryPerOracleComputeUnitGbs;
  }
  
  public function getMemoryPerOracleComputeUnitGbs()
  {
    return $this->memoryPerOracleComputeUnitGbs;
  }
  
  public function setMemoryTableGbs($memoryTableGbs)
  {
    $this->memoryTableGbs = $memoryTableGbs;
  }
  
  public function getMemoryTableGbs()
  {
    return $this->memoryTableGbs;
  }
  
  public function setMtlsConnectionRequired($mtlsConnectionRequired)
  {
    $this->mtlsConnectionRequired = $mtlsConnectionRequired;
  }
  
  public function getMtlsConnectionRequired()
  {
    return $this->mtlsConnectionRequired;
  }
  
  public function setNCharacterSet($nCharacterSet)
  {
    $this->nCharacterSet = $nCharacterSet;
  }
  
  public function getNCharacterSet()
  {
    return $this->nCharacterSet;
  }
  
  public function setNextLongTermBackupTime($nextLongTermBackupTime)
  {
    $this->nextLongTermBackupTime = $nextLongTermBackupTime;
  }
  
  public function getNextLongTermBackupTime()
  {
    return $this->nextLongTermBackupTime;
  }
  
  public function setOciUrl($ociUrl)
  {
    $this->ociUrl = $ociUrl;
  }
  
  public function getOciUrl()
  {
    return $this->ociUrl;
  }
  
  public function setOcid($ocid)
  {
    $this->ocid = $ocid;
  }
  
  public function getOcid()
  {
    return $this->ocid;
  }
  
  public function setOpenMode($openMode)
  {
    $this->openMode = $openMode;
  }
  
  public function getOpenMode()
  {
    return $this->openMode;
  }
  
  public function setOperationsInsightsState($operationsInsightsState)
  {
    $this->operationsInsightsState = $operationsInsightsState;
  }
  
  public function getOperationsInsightsState()
  {
    return $this->operationsInsightsState;
  }
  
  public function setPeerDbIds($peerDbIds)
  {
    $this->peerDbIds = $peerDbIds;
  }
  
  public function getPeerDbIds()
  {
    return $this->peerDbIds;
  }
  
  public function setPermissionLevel($permissionLevel)
  {
    $this->permissionLevel = $permissionLevel;
  }
  
  public function getPermissionLevel()
  {
    return $this->permissionLevel;
  }
  
  public function setPrivateEndpoint($privateEndpoint)
  {
    $this->privateEndpoint = $privateEndpoint;
  }
  
  public function getPrivateEndpoint()
  {
    return $this->privateEndpoint;
  }
  
  public function setPrivateEndpointIp($privateEndpointIp)
  {
    $this->privateEndpointIp = $privateEndpointIp;
  }
  
  public function getPrivateEndpointIp()
  {
    return $this->privateEndpointIp;
  }
  
  public function setPrivateEndpointLabel($privateEndpointLabel)
  {
    $this->privateEndpointLabel = $privateEndpointLabel;
  }
  
  public function getPrivateEndpointLabel()
  {
    return $this->privateEndpointLabel;
  }
  
  public function setRefreshableMode($refreshableMode)
  {
    $this->refreshableMode = $refreshableMode;
  }
  
  public function getRefreshableMode()
  {
    return $this->refreshableMode;
  }
  
  public function setRefreshableState($refreshableState)
  {
    $this->refreshableState = $refreshableState;
  }
  
  public function getRefreshableState()
  {
    return $this->refreshableState;
  }
  
  public function setRole($role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
  
  public function setScheduledOperationDetails($scheduledOperationDetails)
  {
    $this->scheduledOperationDetails = $scheduledOperationDetails;
  }
  
  public function getScheduledOperationDetails()
  {
    return $this->scheduledOperationDetails;
  }
  
  public function setSecretId($secretId)
  {
    $this->secretId = $secretId;
  }
  
  public function getSecretId()
  {
    return $this->secretId;
  }
  
  public function setServiceAgentEmail($serviceAgentEmail)
  {
    $this->serviceAgentEmail = $serviceAgentEmail;
  }
  
  public function getServiceAgentEmail()
  {
    return $this->serviceAgentEmail;
  }
  
  public function setSqlWebDeveloperUrl($sqlWebDeveloperUrl)
  {
    $this->sqlWebDeveloperUrl = $sqlWebDeveloperUrl;
  }
  
  public function getSqlWebDeveloperUrl()
  {
    return $this->sqlWebDeveloperUrl;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setSupportedCloneRegions($supportedCloneRegions)
  {
    $this->supportedCloneRegions = $supportedCloneRegions;
  }
  
  public function getSupportedCloneRegions()
  {
    return $this->supportedCloneRegions;
  }
  
  public function setTotalAutoBackupStorageSizeGbs($totalAutoBackupStorageSizeGbs)
  {
    $this->totalAutoBackupStorageSizeGbs = $totalAutoBackupStorageSizeGbs;
  }
  
  public function getTotalAutoBackupStorageSizeGbs()
  {
    return $this->totalAutoBackupStorageSizeGbs;
  }
  
  public function setUsedDataStorageSizeTbs($usedDataStorageSizeTbs)
  {
    $this->usedDataStorageSizeTbs = $usedDataStorageSizeTbs;
  }
  
  public function getUsedDataStorageSizeTbs()
  {
    return $this->usedDataStorageSizeTbs;
  }
  
  public function setVaultId($vaultId)
  {
    $this->vaultId = $vaultId;
  }
  
  public function getVaultId()
  {
    return $this->vaultId;
  }
}


class_alias(AutonomousDatabaseProperties::class, 'Google_Service_OracleDatabase_AutonomousDatabaseProperties');

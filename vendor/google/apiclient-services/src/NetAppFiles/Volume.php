<?php


namespace Google\Service\NetAppFiles;

class Volume extends \Google\Collection
{
  
  public const ENCRYPTION_TYPE_ENCRYPTION_TYPE_UNSPECIFIED = 'ENCRYPTION_TYPE_UNSPECIFIED';
  
  public const ENCRYPTION_TYPE_SERVICE_MANAGED = 'SERVICE_MANAGED';
  
  public const ENCRYPTION_TYPE_CLOUD_KMS = 'CLOUD_KMS';
  
  public const SECURITY_STYLE_SECURITY_STYLE_UNSPECIFIED = 'SECURITY_STYLE_UNSPECIFIED';
  
  public const SECURITY_STYLE_NTFS = 'NTFS';
  
  public const SECURITY_STYLE_UNIX = 'UNIX';
  
  public const SERVICE_LEVEL_SERVICE_LEVEL_UNSPECIFIED = 'SERVICE_LEVEL_UNSPECIFIED';
  
  public const SERVICE_LEVEL_PREMIUM = 'PREMIUM';
  
  public const SERVICE_LEVEL_EXTREME = 'EXTREME';
  
  public const SERVICE_LEVEL_STANDARD = 'STANDARD';
  
  public const SERVICE_LEVEL_FLEX = 'FLEX';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_READY = 'READY';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_RESTORING = 'RESTORING';
  
  public const STATE_DISABLED = 'DISABLED';
  
  public const STATE_ERROR = 'ERROR';
  
  public const STATE_PREPARING = 'PREPARING';
  
  public const STATE_READ_ONLY = 'READ_ONLY';
  protected $collection_key = 'smbSettings';
  
  public $activeDirectory;
  protected $backupConfigType = BackupConfig::class;
  protected $backupConfigDataType = '';
  protected $blockDevicesType = BlockDevice::class;
  protected $blockDevicesDataType = 'array';
  protected $cacheParametersType = CacheParameters::class;
  protected $cacheParametersDataType = '';
  
  public $capacityGib;
  
  public $coldTierSizeGib;
  
  public $createTime;
  
  public $description;
  
  public $encryptionType;
  protected $exportPolicyType = ExportPolicy::class;
  protected $exportPolicyDataType = '';
  
  public $hasReplication;
  
  public $hotTierSizeUsedGib;
  protected $hybridReplicationParametersType = HybridReplicationParameters::class;
  protected $hybridReplicationParametersDataType = '';
  
  public $kerberosEnabled;
  
  public $kmsConfig;
  
  public $labels;
  
  public $largeCapacity;
  
  public $ldapEnabled;
  protected $mountOptionsType = MountOption::class;
  protected $mountOptionsDataType = 'array';
  
  public $multipleEndpoints;
  
  public $name;
  
  public $network;
  
  public $protocols;
  
  public $psaRange;
  
  public $replicaZone;
  protected $restoreParametersType = RestoreParameters::class;
  protected $restoreParametersDataType = '';
  
  public $restrictedActions;
  
  public $securityStyle;
  
  public $serviceLevel;
  
  public $shareName;
  
  public $smbSettings;
  
  public $snapReserve;
  
  public $snapshotDirectory;
  protected $snapshotPolicyType = SnapshotPolicy::class;
  protected $snapshotPolicyDataType = '';
  
  public $state;
  
  public $stateDetails;
  
  public $storagePool;
  
  public $throughputMibps;
  protected $tieringPolicyType = TieringPolicy::class;
  protected $tieringPolicyDataType = '';
  
  public $unixPermissions;
  
  public $usedGib;
  
  public $zone;

  
  public function setActiveDirectory($activeDirectory)
  {
    $this->activeDirectory = $activeDirectory;
  }
  
  public function getActiveDirectory()
  {
    return $this->activeDirectory;
  }
  
  public function setBackupConfig(BackupConfig $backupConfig)
  {
    $this->backupConfig = $backupConfig;
  }
  
  public function getBackupConfig()
  {
    return $this->backupConfig;
  }
  
  public function setBlockDevices($blockDevices)
  {
    $this->blockDevices = $blockDevices;
  }
  
  public function getBlockDevices()
  {
    return $this->blockDevices;
  }
  
  public function setCacheParameters(CacheParameters $cacheParameters)
  {
    $this->cacheParameters = $cacheParameters;
  }
  
  public function getCacheParameters()
  {
    return $this->cacheParameters;
  }
  
  public function setCapacityGib($capacityGib)
  {
    $this->capacityGib = $capacityGib;
  }
  
  public function getCapacityGib()
  {
    return $this->capacityGib;
  }
  
  public function setColdTierSizeGib($coldTierSizeGib)
  {
    $this->coldTierSizeGib = $coldTierSizeGib;
  }
  
  public function getColdTierSizeGib()
  {
    return $this->coldTierSizeGib;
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
  
  public function setEncryptionType($encryptionType)
  {
    $this->encryptionType = $encryptionType;
  }
  
  public function getEncryptionType()
  {
    return $this->encryptionType;
  }
  
  public function setExportPolicy(ExportPolicy $exportPolicy)
  {
    $this->exportPolicy = $exportPolicy;
  }
  
  public function getExportPolicy()
  {
    return $this->exportPolicy;
  }
  
  public function setHasReplication($hasReplication)
  {
    $this->hasReplication = $hasReplication;
  }
  
  public function getHasReplication()
  {
    return $this->hasReplication;
  }
  
  public function setHotTierSizeUsedGib($hotTierSizeUsedGib)
  {
    $this->hotTierSizeUsedGib = $hotTierSizeUsedGib;
  }
  
  public function getHotTierSizeUsedGib()
  {
    return $this->hotTierSizeUsedGib;
  }
  
  public function setHybridReplicationParameters(HybridReplicationParameters $hybridReplicationParameters)
  {
    $this->hybridReplicationParameters = $hybridReplicationParameters;
  }
  
  public function getHybridReplicationParameters()
  {
    return $this->hybridReplicationParameters;
  }
  
  public function setKerberosEnabled($kerberosEnabled)
  {
    $this->kerberosEnabled = $kerberosEnabled;
  }
  
  public function getKerberosEnabled()
  {
    return $this->kerberosEnabled;
  }
  
  public function setKmsConfig($kmsConfig)
  {
    $this->kmsConfig = $kmsConfig;
  }
  
  public function getKmsConfig()
  {
    return $this->kmsConfig;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLargeCapacity($largeCapacity)
  {
    $this->largeCapacity = $largeCapacity;
  }
  
  public function getLargeCapacity()
  {
    return $this->largeCapacity;
  }
  
  public function setLdapEnabled($ldapEnabled)
  {
    $this->ldapEnabled = $ldapEnabled;
  }
  
  public function getLdapEnabled()
  {
    return $this->ldapEnabled;
  }
  
  public function setMountOptions($mountOptions)
  {
    $this->mountOptions = $mountOptions;
  }
  
  public function getMountOptions()
  {
    return $this->mountOptions;
  }
  
  public function setMultipleEndpoints($multipleEndpoints)
  {
    $this->multipleEndpoints = $multipleEndpoints;
  }
  
  public function getMultipleEndpoints()
  {
    return $this->multipleEndpoints;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setProtocols($protocols)
  {
    $this->protocols = $protocols;
  }
  
  public function getProtocols()
  {
    return $this->protocols;
  }
  
  public function setPsaRange($psaRange)
  {
    $this->psaRange = $psaRange;
  }
  
  public function getPsaRange()
  {
    return $this->psaRange;
  }
  
  public function setReplicaZone($replicaZone)
  {
    $this->replicaZone = $replicaZone;
  }
  
  public function getReplicaZone()
  {
    return $this->replicaZone;
  }
  
  public function setRestoreParameters(RestoreParameters $restoreParameters)
  {
    $this->restoreParameters = $restoreParameters;
  }
  
  public function getRestoreParameters()
  {
    return $this->restoreParameters;
  }
  
  public function setRestrictedActions($restrictedActions)
  {
    $this->restrictedActions = $restrictedActions;
  }
  
  public function getRestrictedActions()
  {
    return $this->restrictedActions;
  }
  
  public function setSecurityStyle($securityStyle)
  {
    $this->securityStyle = $securityStyle;
  }
  
  public function getSecurityStyle()
  {
    return $this->securityStyle;
  }
  
  public function setServiceLevel($serviceLevel)
  {
    $this->serviceLevel = $serviceLevel;
  }
  
  public function getServiceLevel()
  {
    return $this->serviceLevel;
  }
  
  public function setShareName($shareName)
  {
    $this->shareName = $shareName;
  }
  
  public function getShareName()
  {
    return $this->shareName;
  }
  
  public function setSmbSettings($smbSettings)
  {
    $this->smbSettings = $smbSettings;
  }
  
  public function getSmbSettings()
  {
    return $this->smbSettings;
  }
  public function setSnapReserve($snapReserve)
  {
    $this->snapReserve = $snapReserve;
  }
  public function getSnapReserve()
  {
    return $this->snapReserve;
  }
  
  public function setSnapshotDirectory($snapshotDirectory)
  {
    $this->snapshotDirectory = $snapshotDirectory;
  }
  
  public function getSnapshotDirectory()
  {
    return $this->snapshotDirectory;
  }
  
  public function setSnapshotPolicy(SnapshotPolicy $snapshotPolicy)
  {
    $this->snapshotPolicy = $snapshotPolicy;
  }
  
  public function getSnapshotPolicy()
  {
    return $this->snapshotPolicy;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateDetails($stateDetails)
  {
    $this->stateDetails = $stateDetails;
  }
  
  public function getStateDetails()
  {
    return $this->stateDetails;
  }
  
  public function setStoragePool($storagePool)
  {
    $this->storagePool = $storagePool;
  }
  
  public function getStoragePool()
  {
    return $this->storagePool;
  }
  public function setThroughputMibps($throughputMibps)
  {
    $this->throughputMibps = $throughputMibps;
  }
  public function getThroughputMibps()
  {
    return $this->throughputMibps;
  }
  
  public function setTieringPolicy(TieringPolicy $tieringPolicy)
  {
    $this->tieringPolicy = $tieringPolicy;
  }
  
  public function getTieringPolicy()
  {
    return $this->tieringPolicy;
  }
  
  public function setUnixPermissions($unixPermissions)
  {
    $this->unixPermissions = $unixPermissions;
  }
  
  public function getUnixPermissions()
  {
    return $this->unixPermissions;
  }
  
  public function setUsedGib($usedGib)
  {
    $this->usedGib = $usedGib;
  }
  
  public function getUsedGib()
  {
    return $this->usedGib;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(Volume::class, 'Google_Service_NetAppFiles_Volume');

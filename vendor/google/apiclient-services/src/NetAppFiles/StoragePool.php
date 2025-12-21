<?php


namespace Google\Service\NetAppFiles;

class StoragePool extends \Google\Model
{
  
  public const ENCRYPTION_TYPE_ENCRYPTION_TYPE_UNSPECIFIED = 'ENCRYPTION_TYPE_UNSPECIFIED';
  
  public const ENCRYPTION_TYPE_SERVICE_MANAGED = 'SERVICE_MANAGED';
  
  public const ENCRYPTION_TYPE_CLOUD_KMS = 'CLOUD_KMS';
  
  public const QOS_TYPE_QOS_TYPE_UNSPECIFIED = 'QOS_TYPE_UNSPECIFIED';
  
  public const QOS_TYPE_AUTO = 'AUTO';
  
  public const QOS_TYPE_MANUAL = 'MANUAL';
  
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
  
  public const TYPE_STORAGE_POOL_TYPE_UNSPECIFIED = 'STORAGE_POOL_TYPE_UNSPECIFIED';
  
  public const TYPE_FILE = 'FILE';
  
  public const TYPE_UNIFIED = 'UNIFIED';
  
  public const TYPE_UNIFIED_LARGE_CAPACITY = 'UNIFIED_LARGE_CAPACITY';
  
  public $activeDirectory;
  
  public $allowAutoTiering;
  
  public $availableThroughputMibps;
  
  public $capacityGib;
  
  public $coldTierSizeUsedGib;
  
  public $createTime;
  
  public $customPerformanceEnabled;
  
  public $description;
  
  public $enableHotTierAutoResize;
  
  public $encryptionType;
  
  public $globalAccessAllowed;
  
  public $hotTierSizeGib;
  
  public $hotTierSizeUsedGib;
  
  public $kmsConfig;
  
  public $labels;
  
  public $ldapEnabled;
  
  public $name;
  
  public $network;
  
  public $psaRange;
  
  public $qosType;
  
  public $replicaZone;
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $serviceLevel;
  
  public $state;
  
  public $stateDetails;
  
  public $totalIops;
  
  public $totalThroughputMibps;
  
  public $type;
  
  public $volumeCapacityGib;
  
  public $volumeCount;
  
  public $zone;

  
  public function setActiveDirectory($activeDirectory)
  {
    $this->activeDirectory = $activeDirectory;
  }
  
  public function getActiveDirectory()
  {
    return $this->activeDirectory;
  }
  
  public function setAllowAutoTiering($allowAutoTiering)
  {
    $this->allowAutoTiering = $allowAutoTiering;
  }
  
  public function getAllowAutoTiering()
  {
    return $this->allowAutoTiering;
  }
  public function setAvailableThroughputMibps($availableThroughputMibps)
  {
    $this->availableThroughputMibps = $availableThroughputMibps;
  }
  public function getAvailableThroughputMibps()
  {
    return $this->availableThroughputMibps;
  }
  
  public function setCapacityGib($capacityGib)
  {
    $this->capacityGib = $capacityGib;
  }
  
  public function getCapacityGib()
  {
    return $this->capacityGib;
  }
  
  public function setColdTierSizeUsedGib($coldTierSizeUsedGib)
  {
    $this->coldTierSizeUsedGib = $coldTierSizeUsedGib;
  }
  
  public function getColdTierSizeUsedGib()
  {
    return $this->coldTierSizeUsedGib;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCustomPerformanceEnabled($customPerformanceEnabled)
  {
    $this->customPerformanceEnabled = $customPerformanceEnabled;
  }
  
  public function getCustomPerformanceEnabled()
  {
    return $this->customPerformanceEnabled;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEnableHotTierAutoResize($enableHotTierAutoResize)
  {
    $this->enableHotTierAutoResize = $enableHotTierAutoResize;
  }
  
  public function getEnableHotTierAutoResize()
  {
    return $this->enableHotTierAutoResize;
  }
  
  public function setEncryptionType($encryptionType)
  {
    $this->encryptionType = $encryptionType;
  }
  
  public function getEncryptionType()
  {
    return $this->encryptionType;
  }
  
  public function setGlobalAccessAllowed($globalAccessAllowed)
  {
    $this->globalAccessAllowed = $globalAccessAllowed;
  }
  
  public function getGlobalAccessAllowed()
  {
    return $this->globalAccessAllowed;
  }
  
  public function setHotTierSizeGib($hotTierSizeGib)
  {
    $this->hotTierSizeGib = $hotTierSizeGib;
  }
  
  public function getHotTierSizeGib()
  {
    return $this->hotTierSizeGib;
  }
  
  public function setHotTierSizeUsedGib($hotTierSizeUsedGib)
  {
    $this->hotTierSizeUsedGib = $hotTierSizeUsedGib;
  }
  
  public function getHotTierSizeUsedGib()
  {
    return $this->hotTierSizeUsedGib;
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
  
  public function setLdapEnabled($ldapEnabled)
  {
    $this->ldapEnabled = $ldapEnabled;
  }
  
  public function getLdapEnabled()
  {
    return $this->ldapEnabled;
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
  
  public function setPsaRange($psaRange)
  {
    $this->psaRange = $psaRange;
  }
  
  public function getPsaRange()
  {
    return $this->psaRange;
  }
  
  public function setQosType($qosType)
  {
    $this->qosType = $qosType;
  }
  
  public function getQosType()
  {
    return $this->qosType;
  }
  
  public function setReplicaZone($replicaZone)
  {
    $this->replicaZone = $replicaZone;
  }
  
  public function getReplicaZone()
  {
    return $this->replicaZone;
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
  
  public function setServiceLevel($serviceLevel)
  {
    $this->serviceLevel = $serviceLevel;
  }
  
  public function getServiceLevel()
  {
    return $this->serviceLevel;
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
  
  public function setTotalIops($totalIops)
  {
    $this->totalIops = $totalIops;
  }
  
  public function getTotalIops()
  {
    return $this->totalIops;
  }
  
  public function setTotalThroughputMibps($totalThroughputMibps)
  {
    $this->totalThroughputMibps = $totalThroughputMibps;
  }
  
  public function getTotalThroughputMibps()
  {
    return $this->totalThroughputMibps;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setVolumeCapacityGib($volumeCapacityGib)
  {
    $this->volumeCapacityGib = $volumeCapacityGib;
  }
  
  public function getVolumeCapacityGib()
  {
    return $this->volumeCapacityGib;
  }
  
  public function setVolumeCount($volumeCount)
  {
    $this->volumeCount = $volumeCount;
  }
  
  public function getVolumeCount()
  {
    return $this->volumeCount;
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


class_alias(StoragePool::class, 'Google_Service_NetAppFiles_StoragePool');

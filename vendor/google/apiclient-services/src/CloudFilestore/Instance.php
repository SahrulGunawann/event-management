<?php


namespace Google\Service\CloudFilestore;

class Instance extends \Google\Collection
{
  
  public const PROTOCOL_FILE_PROTOCOL_UNSPECIFIED = 'FILE_PROTOCOL_UNSPECIFIED';
  
  public const PROTOCOL_NFS_V3 = 'NFS_V3';
  
  public const PROTOCOL_NFS_V4_1 = 'NFS_V4_1';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_READY = 'READY';
  
  public const STATE_REPAIRING = 'REPAIRING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_ERROR = 'ERROR';
  
  public const STATE_RESTORING = 'RESTORING';
  
  public const STATE_SUSPENDED = 'SUSPENDED';
  
  public const STATE_SUSPENDING = 'SUSPENDING';
  
  public const STATE_RESUMING = 'RESUMING';
  
  public const STATE_REVERTING = 'REVERTING';
  
  public const STATE_PROMOTING = 'PROMOTING';
  
  public const TIER_TIER_UNSPECIFIED = 'TIER_UNSPECIFIED';
  
  public const TIER_STANDARD = 'STANDARD';
  
  public const TIER_PREMIUM = 'PREMIUM';
  
  public const TIER_BASIC_HDD = 'BASIC_HDD';
  
  public const TIER_BASIC_SSD = 'BASIC_SSD';
  
  public const TIER_HIGH_SCALE_SSD = 'HIGH_SCALE_SSD';
  
  public const TIER_ENTERPRISE = 'ENTERPRISE';
  
  public const TIER_ZONAL = 'ZONAL';
  
  public const TIER_REGIONAL = 'REGIONAL';
  protected $collection_key = 'suspensionReasons';
  
  public $capacityStepSizeGb;
  
  public $createTime;
  
  public $customPerformanceSupported;
  
  public $deletionProtectionEnabled;
  
  public $deletionProtectionReason;
  
  public $description;
  protected $directoryServicesType = DirectoryServicesConfig::class;
  protected $directoryServicesDataType = '';
  
  public $etag;
  protected $fileSharesType = FileShareConfig::class;
  protected $fileSharesDataType = 'array';
  
  public $kmsKeyName;
  
  public $labels;
  
  public $maxCapacityGb;
  
  public $minCapacityGb;
  
  public $name;
  protected $networksType = NetworkConfig::class;
  protected $networksDataType = 'array';
  protected $performanceConfigType = PerformanceConfig::class;
  protected $performanceConfigDataType = '';
  protected $performanceLimitsType = PerformanceLimits::class;
  protected $performanceLimitsDataType = '';
  
  public $protocol;
  protected $replicationType = Replication::class;
  protected $replicationDataType = '';
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $state;
  
  public $statusMessage;
  
  public $suspensionReasons;
  
  public $tags;
  
  public $tier;

  
  public function setCapacityStepSizeGb($capacityStepSizeGb)
  {
    $this->capacityStepSizeGb = $capacityStepSizeGb;
  }
  
  public function getCapacityStepSizeGb()
  {
    return $this->capacityStepSizeGb;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCustomPerformanceSupported($customPerformanceSupported)
  {
    $this->customPerformanceSupported = $customPerformanceSupported;
  }
  
  public function getCustomPerformanceSupported()
  {
    return $this->customPerformanceSupported;
  }
  
  public function setDeletionProtectionEnabled($deletionProtectionEnabled)
  {
    $this->deletionProtectionEnabled = $deletionProtectionEnabled;
  }
  
  public function getDeletionProtectionEnabled()
  {
    return $this->deletionProtectionEnabled;
  }
  
  public function setDeletionProtectionReason($deletionProtectionReason)
  {
    $this->deletionProtectionReason = $deletionProtectionReason;
  }
  
  public function getDeletionProtectionReason()
  {
    return $this->deletionProtectionReason;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDirectoryServices(DirectoryServicesConfig $directoryServices)
  {
    $this->directoryServices = $directoryServices;
  }
  
  public function getDirectoryServices()
  {
    return $this->directoryServices;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setFileShares($fileShares)
  {
    $this->fileShares = $fileShares;
  }
  
  public function getFileShares()
  {
    return $this->fileShares;
  }
  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMaxCapacityGb($maxCapacityGb)
  {
    $this->maxCapacityGb = $maxCapacityGb;
  }
  
  public function getMaxCapacityGb()
  {
    return $this->maxCapacityGb;
  }
  
  public function setMinCapacityGb($minCapacityGb)
  {
    $this->minCapacityGb = $minCapacityGb;
  }
  
  public function getMinCapacityGb()
  {
    return $this->minCapacityGb;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetworks($networks)
  {
    $this->networks = $networks;
  }
  
  public function getNetworks()
  {
    return $this->networks;
  }
  
  public function setPerformanceConfig(PerformanceConfig $performanceConfig)
  {
    $this->performanceConfig = $performanceConfig;
  }
  
  public function getPerformanceConfig()
  {
    return $this->performanceConfig;
  }
  
  public function setPerformanceLimits(PerformanceLimits $performanceLimits)
  {
    $this->performanceLimits = $performanceLimits;
  }
  
  public function getPerformanceLimits()
  {
    return $this->performanceLimits;
  }
  
  public function setProtocol($protocol)
  {
    $this->protocol = $protocol;
  }
  
  public function getProtocol()
  {
    return $this->protocol;
  }
  
  public function setReplication(Replication $replication)
  {
    $this->replication = $replication;
  }
  
  public function getReplication()
  {
    return $this->replication;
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
}


class_alias(Instance::class, 'Google_Service_CloudFilestore_Instance');

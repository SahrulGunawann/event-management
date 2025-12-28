<?php


namespace Google\Service\Baremetalsolution;

class Volume extends \Google\Collection
{
  
  public const PERFORMANCE_TIER_VOLUME_PERFORMANCE_TIER_UNSPECIFIED = 'VOLUME_PERFORMANCE_TIER_UNSPECIFIED';
  
  public const PERFORMANCE_TIER_VOLUME_PERFORMANCE_TIER_SHARED = 'VOLUME_PERFORMANCE_TIER_SHARED';
  
  public const PERFORMANCE_TIER_VOLUME_PERFORMANCE_TIER_ASSIGNED = 'VOLUME_PERFORMANCE_TIER_ASSIGNED';
  
  public const PERFORMANCE_TIER_VOLUME_PERFORMANCE_TIER_HT = 'VOLUME_PERFORMANCE_TIER_HT';
  
  public const PERFORMANCE_TIER_VOLUME_PERFORMANCE_TIER_QOS2_PERFORMANCE = 'VOLUME_PERFORMANCE_TIER_QOS2_PERFORMANCE';
  
  public const PROTOCOL_PROTOCOL_UNSPECIFIED = 'PROTOCOL_UNSPECIFIED';
  
  public const PROTOCOL_FIBRE_CHANNEL = 'FIBRE_CHANNEL';
  
  public const PROTOCOL_NFS = 'NFS';
  
  public const SNAPSHOT_AUTO_DELETE_BEHAVIOR_SNAPSHOT_AUTO_DELETE_BEHAVIOR_UNSPECIFIED = 'SNAPSHOT_AUTO_DELETE_BEHAVIOR_UNSPECIFIED';
  
  public const SNAPSHOT_AUTO_DELETE_BEHAVIOR_DISABLED = 'DISABLED';
  
  public const SNAPSHOT_AUTO_DELETE_BEHAVIOR_OLDEST_FIRST = 'OLDEST_FIRST';
  
  public const SNAPSHOT_AUTO_DELETE_BEHAVIOR_NEWEST_FIRST = 'NEWEST_FIRST';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_READY = 'READY';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_COOL_OFF = 'COOL_OFF';
  
  public const STORAGE_TYPE_STORAGE_TYPE_UNSPECIFIED = 'STORAGE_TYPE_UNSPECIFIED';
  
  public const STORAGE_TYPE_SSD = 'SSD';
  
  public const STORAGE_TYPE_HDD = 'HDD';
  
  public const WORKLOAD_PROFILE_WORKLOAD_PROFILE_UNSPECIFIED = 'WORKLOAD_PROFILE_UNSPECIFIED';
  
  public const WORKLOAD_PROFILE_GENERIC = 'GENERIC';
  
  public const WORKLOAD_PROFILE_HANA = 'HANA';
  protected $collection_key = 'instances';
  
  public $attached;
  
  public $autoGrownSizeGib;
  
  public $bootVolume;
  
  public $currentSizeGib;
  
  public $emergencySizeGib;
  
  public $expireTime;
  
  public $id;
  
  public $instances;
  
  public $labels;
  
  public $maxSizeGib;
  
  public $name;
  
  public $notes;
  
  public $originallyRequestedSizeGib;
  
  public $performanceTier;
  
  public $pod;
  
  public $protocol;
  
  public $remainingSpaceGib;
  
  public $requestedSizeGib;
  
  public $snapshotAutoDeleteBehavior;
  
  public $snapshotEnabled;
  protected $snapshotReservationDetailType = SnapshotReservationDetail::class;
  protected $snapshotReservationDetailDataType = '';
  
  public $state;
  
  public $storageType;
  
  public $workloadProfile;

  
  public function setAttached($attached)
  {
    $this->attached = $attached;
  }
  
  public function getAttached()
  {
    return $this->attached;
  }
  
  public function setAutoGrownSizeGib($autoGrownSizeGib)
  {
    $this->autoGrownSizeGib = $autoGrownSizeGib;
  }
  
  public function getAutoGrownSizeGib()
  {
    return $this->autoGrownSizeGib;
  }
  
  public function setBootVolume($bootVolume)
  {
    $this->bootVolume = $bootVolume;
  }
  
  public function getBootVolume()
  {
    return $this->bootVolume;
  }
  
  public function setCurrentSizeGib($currentSizeGib)
  {
    $this->currentSizeGib = $currentSizeGib;
  }
  
  public function getCurrentSizeGib()
  {
    return $this->currentSizeGib;
  }
  
  public function setEmergencySizeGib($emergencySizeGib)
  {
    $this->emergencySizeGib = $emergencySizeGib;
  }
  
  public function getEmergencySizeGib()
  {
    return $this->emergencySizeGib;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInstances($instances)
  {
    $this->instances = $instances;
  }
  
  public function getInstances()
  {
    return $this->instances;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMaxSizeGib($maxSizeGib)
  {
    $this->maxSizeGib = $maxSizeGib;
  }
  
  public function getMaxSizeGib()
  {
    return $this->maxSizeGib;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNotes($notes)
  {
    $this->notes = $notes;
  }
  
  public function getNotes()
  {
    return $this->notes;
  }
  
  public function setOriginallyRequestedSizeGib($originallyRequestedSizeGib)
  {
    $this->originallyRequestedSizeGib = $originallyRequestedSizeGib;
  }
  
  public function getOriginallyRequestedSizeGib()
  {
    return $this->originallyRequestedSizeGib;
  }
  
  public function setPerformanceTier($performanceTier)
  {
    $this->performanceTier = $performanceTier;
  }
  
  public function getPerformanceTier()
  {
    return $this->performanceTier;
  }
  
  public function setPod($pod)
  {
    $this->pod = $pod;
  }
  
  public function getPod()
  {
    return $this->pod;
  }
  
  public function setProtocol($protocol)
  {
    $this->protocol = $protocol;
  }
  
  public function getProtocol()
  {
    return $this->protocol;
  }
  
  public function setRemainingSpaceGib($remainingSpaceGib)
  {
    $this->remainingSpaceGib = $remainingSpaceGib;
  }
  
  public function getRemainingSpaceGib()
  {
    return $this->remainingSpaceGib;
  }
  
  public function setRequestedSizeGib($requestedSizeGib)
  {
    $this->requestedSizeGib = $requestedSizeGib;
  }
  
  public function getRequestedSizeGib()
  {
    return $this->requestedSizeGib;
  }
  
  public function setSnapshotAutoDeleteBehavior($snapshotAutoDeleteBehavior)
  {
    $this->snapshotAutoDeleteBehavior = $snapshotAutoDeleteBehavior;
  }
  
  public function getSnapshotAutoDeleteBehavior()
  {
    return $this->snapshotAutoDeleteBehavior;
  }
  
  public function setSnapshotEnabled($snapshotEnabled)
  {
    $this->snapshotEnabled = $snapshotEnabled;
  }
  
  public function getSnapshotEnabled()
  {
    return $this->snapshotEnabled;
  }
  
  public function setSnapshotReservationDetail(SnapshotReservationDetail $snapshotReservationDetail)
  {
    $this->snapshotReservationDetail = $snapshotReservationDetail;
  }
  
  public function getSnapshotReservationDetail()
  {
    return $this->snapshotReservationDetail;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStorageType($storageType)
  {
    $this->storageType = $storageType;
  }
  
  public function getStorageType()
  {
    return $this->storageType;
  }
  
  public function setWorkloadProfile($workloadProfile)
  {
    $this->workloadProfile = $workloadProfile;
  }
  
  public function getWorkloadProfile()
  {
    return $this->workloadProfile;
  }
}


class_alias(Volume::class, 'Google_Service_Baremetalsolution_Volume');

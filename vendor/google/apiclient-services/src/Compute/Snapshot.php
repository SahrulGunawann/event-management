<?php


namespace Google\Service\Compute;

class Snapshot extends \Google\Collection
{
  
  public const ARCHITECTURE_ARCHITECTURE_UNSPECIFIED = 'ARCHITECTURE_UNSPECIFIED';
  
  public const ARCHITECTURE_ARM64 = 'ARM64';
  
  public const ARCHITECTURE_X86_64 = 'X86_64';
  public const SNAPSHOT_TYPE_ARCHIVE = 'ARCHIVE';
  public const SNAPSHOT_TYPE_STANDARD = 'STANDARD';
  
  public const STATUS_CREATING = 'CREATING';
  
  public const STATUS_DELETING = 'DELETING';
  
  public const STATUS_FAILED = 'FAILED';
  
  public const STATUS_READY = 'READY';
  
  public const STATUS_UPLOADING = 'UPLOADING';
  public const STORAGE_BYTES_STATUS_UPDATING = 'UPDATING';
  public const STORAGE_BYTES_STATUS_UP_TO_DATE = 'UP_TO_DATE';
  protected $collection_key = 'storageLocations';
  
  public $architecture;
  
  public $autoCreated;
  
  public $chainName;
  
  public $creationSizeBytes;
  
  public $creationTimestamp;
  
  public $description;
  
  public $diskSizeGb;
  
  public $downloadBytes;
  
  public $enableConfidentialCompute;
  
  public $guestFlush;
  protected $guestOsFeaturesType = GuestOsFeature::class;
  protected $guestOsFeaturesDataType = 'array';
  
  public $id;
  
  public $kind;
  
  public $labelFingerprint;
  
  public $labels;
  
  public $licenseCodes;
  
  public $licenses;
  
  public $locationHint;
  
  public $name;
  protected $paramsType = SnapshotParams::class;
  protected $paramsDataType = '';
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $selfLink;
  protected $snapshotEncryptionKeyType = CustomerEncryptionKey::class;
  protected $snapshotEncryptionKeyDataType = '';
  
  public $snapshotType;
  
  public $sourceDisk;
  protected $sourceDiskEncryptionKeyType = CustomerEncryptionKey::class;
  protected $sourceDiskEncryptionKeyDataType = '';
  
  public $sourceDiskForRecoveryCheckpoint;
  
  public $sourceDiskId;
  
  public $sourceInstantSnapshot;
  protected $sourceInstantSnapshotEncryptionKeyType = CustomerEncryptionKey::class;
  protected $sourceInstantSnapshotEncryptionKeyDataType = '';
  
  public $sourceInstantSnapshotId;
  
  public $sourceSnapshotSchedulePolicy;
  
  public $sourceSnapshotSchedulePolicyId;
  
  public $status;
  
  public $storageBytes;
  
  public $storageBytesStatus;
  
  public $storageLocations;

  
  public function setArchitecture($architecture)
  {
    $this->architecture = $architecture;
  }
  
  public function getArchitecture()
  {
    return $this->architecture;
  }
  
  public function setAutoCreated($autoCreated)
  {
    $this->autoCreated = $autoCreated;
  }
  
  public function getAutoCreated()
  {
    return $this->autoCreated;
  }
  
  public function setChainName($chainName)
  {
    $this->chainName = $chainName;
  }
  
  public function getChainName()
  {
    return $this->chainName;
  }
  
  public function setCreationSizeBytes($creationSizeBytes)
  {
    $this->creationSizeBytes = $creationSizeBytes;
  }
  
  public function getCreationSizeBytes()
  {
    return $this->creationSizeBytes;
  }
  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDiskSizeGb($diskSizeGb)
  {
    $this->diskSizeGb = $diskSizeGb;
  }
  
  public function getDiskSizeGb()
  {
    return $this->diskSizeGb;
  }
  
  public function setDownloadBytes($downloadBytes)
  {
    $this->downloadBytes = $downloadBytes;
  }
  
  public function getDownloadBytes()
  {
    return $this->downloadBytes;
  }
  
  public function setEnableConfidentialCompute($enableConfidentialCompute)
  {
    $this->enableConfidentialCompute = $enableConfidentialCompute;
  }
  
  public function getEnableConfidentialCompute()
  {
    return $this->enableConfidentialCompute;
  }
  
  public function setGuestFlush($guestFlush)
  {
    $this->guestFlush = $guestFlush;
  }
  
  public function getGuestFlush()
  {
    return $this->guestFlush;
  }
  
  public function setGuestOsFeatures($guestOsFeatures)
  {
    $this->guestOsFeatures = $guestOsFeatures;
  }
  
  public function getGuestOsFeatures()
  {
    return $this->guestOsFeatures;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLabelFingerprint($labelFingerprint)
  {
    $this->labelFingerprint = $labelFingerprint;
  }
  
  public function getLabelFingerprint()
  {
    return $this->labelFingerprint;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLicenseCodes($licenseCodes)
  {
    $this->licenseCodes = $licenseCodes;
  }
  
  public function getLicenseCodes()
  {
    return $this->licenseCodes;
  }
  
  public function setLicenses($licenses)
  {
    $this->licenses = $licenses;
  }
  
  public function getLicenses()
  {
    return $this->licenses;
  }
  
  public function setLocationHint($locationHint)
  {
    $this->locationHint = $locationHint;
  }
  
  public function getLocationHint()
  {
    return $this->locationHint;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParams(SnapshotParams $params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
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
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setSnapshotEncryptionKey(CustomerEncryptionKey $snapshotEncryptionKey)
  {
    $this->snapshotEncryptionKey = $snapshotEncryptionKey;
  }
  
  public function getSnapshotEncryptionKey()
  {
    return $this->snapshotEncryptionKey;
  }
  
  public function setSnapshotType($snapshotType)
  {
    $this->snapshotType = $snapshotType;
  }
  
  public function getSnapshotType()
  {
    return $this->snapshotType;
  }
  
  public function setSourceDisk($sourceDisk)
  {
    $this->sourceDisk = $sourceDisk;
  }
  
  public function getSourceDisk()
  {
    return $this->sourceDisk;
  }
  
  public function setSourceDiskEncryptionKey(CustomerEncryptionKey $sourceDiskEncryptionKey)
  {
    $this->sourceDiskEncryptionKey = $sourceDiskEncryptionKey;
  }
  
  public function getSourceDiskEncryptionKey()
  {
    return $this->sourceDiskEncryptionKey;
  }
  
  public function setSourceDiskForRecoveryCheckpoint($sourceDiskForRecoveryCheckpoint)
  {
    $this->sourceDiskForRecoveryCheckpoint = $sourceDiskForRecoveryCheckpoint;
  }
  
  public function getSourceDiskForRecoveryCheckpoint()
  {
    return $this->sourceDiskForRecoveryCheckpoint;
  }
  
  public function setSourceDiskId($sourceDiskId)
  {
    $this->sourceDiskId = $sourceDiskId;
  }
  
  public function getSourceDiskId()
  {
    return $this->sourceDiskId;
  }
  
  public function setSourceInstantSnapshot($sourceInstantSnapshot)
  {
    $this->sourceInstantSnapshot = $sourceInstantSnapshot;
  }
  
  public function getSourceInstantSnapshot()
  {
    return $this->sourceInstantSnapshot;
  }
  
  public function setSourceInstantSnapshotEncryptionKey(CustomerEncryptionKey $sourceInstantSnapshotEncryptionKey)
  {
    $this->sourceInstantSnapshotEncryptionKey = $sourceInstantSnapshotEncryptionKey;
  }
  
  public function getSourceInstantSnapshotEncryptionKey()
  {
    return $this->sourceInstantSnapshotEncryptionKey;
  }
  
  public function setSourceInstantSnapshotId($sourceInstantSnapshotId)
  {
    $this->sourceInstantSnapshotId = $sourceInstantSnapshotId;
  }
  
  public function getSourceInstantSnapshotId()
  {
    return $this->sourceInstantSnapshotId;
  }
  
  public function setSourceSnapshotSchedulePolicy($sourceSnapshotSchedulePolicy)
  {
    $this->sourceSnapshotSchedulePolicy = $sourceSnapshotSchedulePolicy;
  }
  
  public function getSourceSnapshotSchedulePolicy()
  {
    return $this->sourceSnapshotSchedulePolicy;
  }
  
  public function setSourceSnapshotSchedulePolicyId($sourceSnapshotSchedulePolicyId)
  {
    $this->sourceSnapshotSchedulePolicyId = $sourceSnapshotSchedulePolicyId;
  }
  
  public function getSourceSnapshotSchedulePolicyId()
  {
    return $this->sourceSnapshotSchedulePolicyId;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setStorageBytes($storageBytes)
  {
    $this->storageBytes = $storageBytes;
  }
  
  public function getStorageBytes()
  {
    return $this->storageBytes;
  }
  
  public function setStorageBytesStatus($storageBytesStatus)
  {
    $this->storageBytesStatus = $storageBytesStatus;
  }
  
  public function getStorageBytesStatus()
  {
    return $this->storageBytesStatus;
  }
  
  public function setStorageLocations($storageLocations)
  {
    $this->storageLocations = $storageLocations;
  }
  
  public function getStorageLocations()
  {
    return $this->storageLocations;
  }
}


class_alias(Snapshot::class, 'Google_Service_Compute_Snapshot');

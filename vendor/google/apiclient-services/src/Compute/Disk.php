<?php


namespace Google\Service\Compute;

class Disk extends \Google\Collection
{
  
  public const ACCESS_MODE_READ_ONLY_MANY = 'READ_ONLY_MANY';
  
  public const ACCESS_MODE_READ_WRITE_MANY = 'READ_WRITE_MANY';
  
  public const ACCESS_MODE_READ_WRITE_SINGLE = 'READ_WRITE_SINGLE';
  
  public const ARCHITECTURE_ARCHITECTURE_UNSPECIFIED = 'ARCHITECTURE_UNSPECIFIED';
  
  public const ARCHITECTURE_ARM64 = 'ARM64';
  
  public const ARCHITECTURE_X86_64 = 'X86_64';
  
  public const STATUS_CREATING = 'CREATING';
  
  public const STATUS_DELETING = 'DELETING';
  
  public const STATUS_FAILED = 'FAILED';
  
  public const STATUS_READY = 'READY';
  
  public const STATUS_RESTORING = 'RESTORING';
  
  public const STATUS_UNAVAILABLE = 'UNAVAILABLE';
  protected $collection_key = 'users';
  
  public $accessMode;
  
  public $architecture;
  protected $asyncPrimaryDiskType = DiskAsyncReplication::class;
  protected $asyncPrimaryDiskDataType = '';
  protected $asyncSecondaryDisksType = DiskAsyncReplicationList::class;
  protected $asyncSecondaryDisksDataType = 'map';
  
  public $creationTimestamp;
  
  public $description;
  protected $diskEncryptionKeyType = CustomerEncryptionKey::class;
  protected $diskEncryptionKeyDataType = '';
  
  public $enableConfidentialCompute;
  protected $guestOsFeaturesType = GuestOsFeature::class;
  protected $guestOsFeaturesDataType = 'array';
  
  public $id;
  
  public $kind;
  
  public $labelFingerprint;
  
  public $labels;
  
  public $lastAttachTimestamp;
  
  public $lastDetachTimestamp;
  
  public $licenseCodes;
  
  public $licenses;
  
  public $locationHint;
  
  public $name;
  
  public $options;
  protected $paramsType = DiskParams::class;
  protected $paramsDataType = '';
  
  public $physicalBlockSizeBytes;
  
  public $provisionedIops;
  
  public $provisionedThroughput;
  
  public $region;
  
  public $replicaZones;
  
  public $resourcePolicies;
  protected $resourceStatusType = DiskResourceStatus::class;
  protected $resourceStatusDataType = '';
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $selfLink;
  
  public $sizeGb;
  
  public $sourceConsistencyGroupPolicy;
  
  public $sourceConsistencyGroupPolicyId;
  
  public $sourceDisk;
  
  public $sourceDiskId;
  
  public $sourceImage;
  protected $sourceImageEncryptionKeyType = CustomerEncryptionKey::class;
  protected $sourceImageEncryptionKeyDataType = '';
  
  public $sourceImageId;
  
  public $sourceInstantSnapshot;
  
  public $sourceInstantSnapshotId;
  
  public $sourceSnapshot;
  protected $sourceSnapshotEncryptionKeyType = CustomerEncryptionKey::class;
  protected $sourceSnapshotEncryptionKeyDataType = '';
  
  public $sourceSnapshotId;
  
  public $sourceStorageObject;
  
  public $status;
  
  public $storagePool;
  
  public $type;
  
  public $users;
  
  public $zone;

  
  public function setAccessMode($accessMode)
  {
    $this->accessMode = $accessMode;
  }
  
  public function getAccessMode()
  {
    return $this->accessMode;
  }
  
  public function setArchitecture($architecture)
  {
    $this->architecture = $architecture;
  }
  
  public function getArchitecture()
  {
    return $this->architecture;
  }
  
  public function setAsyncPrimaryDisk(DiskAsyncReplication $asyncPrimaryDisk)
  {
    $this->asyncPrimaryDisk = $asyncPrimaryDisk;
  }
  
  public function getAsyncPrimaryDisk()
  {
    return $this->asyncPrimaryDisk;
  }
  
  public function setAsyncSecondaryDisks($asyncSecondaryDisks)
  {
    $this->asyncSecondaryDisks = $asyncSecondaryDisks;
  }
  
  public function getAsyncSecondaryDisks()
  {
    return $this->asyncSecondaryDisks;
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
  
  public function setDiskEncryptionKey(CustomerEncryptionKey $diskEncryptionKey)
  {
    $this->diskEncryptionKey = $diskEncryptionKey;
  }
  
  public function getDiskEncryptionKey()
  {
    return $this->diskEncryptionKey;
  }
  
  public function setEnableConfidentialCompute($enableConfidentialCompute)
  {
    $this->enableConfidentialCompute = $enableConfidentialCompute;
  }
  
  public function getEnableConfidentialCompute()
  {
    return $this->enableConfidentialCompute;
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
  
  public function setLastAttachTimestamp($lastAttachTimestamp)
  {
    $this->lastAttachTimestamp = $lastAttachTimestamp;
  }
  
  public function getLastAttachTimestamp()
  {
    return $this->lastAttachTimestamp;
  }
  
  public function setLastDetachTimestamp($lastDetachTimestamp)
  {
    $this->lastDetachTimestamp = $lastDetachTimestamp;
  }
  
  public function getLastDetachTimestamp()
  {
    return $this->lastDetachTimestamp;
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
  
  public function setOptions($options)
  {
    $this->options = $options;
  }
  
  public function getOptions()
  {
    return $this->options;
  }
  
  public function setParams(DiskParams $params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
  
  public function setPhysicalBlockSizeBytes($physicalBlockSizeBytes)
  {
    $this->physicalBlockSizeBytes = $physicalBlockSizeBytes;
  }
  
  public function getPhysicalBlockSizeBytes()
  {
    return $this->physicalBlockSizeBytes;
  }
  
  public function setProvisionedIops($provisionedIops)
  {
    $this->provisionedIops = $provisionedIops;
  }
  
  public function getProvisionedIops()
  {
    return $this->provisionedIops;
  }
  
  public function setProvisionedThroughput($provisionedThroughput)
  {
    $this->provisionedThroughput = $provisionedThroughput;
  }
  
  public function getProvisionedThroughput()
  {
    return $this->provisionedThroughput;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setReplicaZones($replicaZones)
  {
    $this->replicaZones = $replicaZones;
  }
  
  public function getReplicaZones()
  {
    return $this->replicaZones;
  }
  
  public function setResourcePolicies($resourcePolicies)
  {
    $this->resourcePolicies = $resourcePolicies;
  }
  
  public function getResourcePolicies()
  {
    return $this->resourcePolicies;
  }
  
  public function setResourceStatus(DiskResourceStatus $resourceStatus)
  {
    $this->resourceStatus = $resourceStatus;
  }
  
  public function getResourceStatus()
  {
    return $this->resourceStatus;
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
  
  public function setSizeGb($sizeGb)
  {
    $this->sizeGb = $sizeGb;
  }
  
  public function getSizeGb()
  {
    return $this->sizeGb;
  }
  
  public function setSourceConsistencyGroupPolicy($sourceConsistencyGroupPolicy)
  {
    $this->sourceConsistencyGroupPolicy = $sourceConsistencyGroupPolicy;
  }
  
  public function getSourceConsistencyGroupPolicy()
  {
    return $this->sourceConsistencyGroupPolicy;
  }
  
  public function setSourceConsistencyGroupPolicyId($sourceConsistencyGroupPolicyId)
  {
    $this->sourceConsistencyGroupPolicyId = $sourceConsistencyGroupPolicyId;
  }
  
  public function getSourceConsistencyGroupPolicyId()
  {
    return $this->sourceConsistencyGroupPolicyId;
  }
  
  public function setSourceDisk($sourceDisk)
  {
    $this->sourceDisk = $sourceDisk;
  }
  
  public function getSourceDisk()
  {
    return $this->sourceDisk;
  }
  
  public function setSourceDiskId($sourceDiskId)
  {
    $this->sourceDiskId = $sourceDiskId;
  }
  
  public function getSourceDiskId()
  {
    return $this->sourceDiskId;
  }
  
  public function setSourceImage($sourceImage)
  {
    $this->sourceImage = $sourceImage;
  }
  
  public function getSourceImage()
  {
    return $this->sourceImage;
  }
  
  public function setSourceImageEncryptionKey(CustomerEncryptionKey $sourceImageEncryptionKey)
  {
    $this->sourceImageEncryptionKey = $sourceImageEncryptionKey;
  }
  
  public function getSourceImageEncryptionKey()
  {
    return $this->sourceImageEncryptionKey;
  }
  
  public function setSourceImageId($sourceImageId)
  {
    $this->sourceImageId = $sourceImageId;
  }
  
  public function getSourceImageId()
  {
    return $this->sourceImageId;
  }
  
  public function setSourceInstantSnapshot($sourceInstantSnapshot)
  {
    $this->sourceInstantSnapshot = $sourceInstantSnapshot;
  }
  
  public function getSourceInstantSnapshot()
  {
    return $this->sourceInstantSnapshot;
  }
  
  public function setSourceInstantSnapshotId($sourceInstantSnapshotId)
  {
    $this->sourceInstantSnapshotId = $sourceInstantSnapshotId;
  }
  
  public function getSourceInstantSnapshotId()
  {
    return $this->sourceInstantSnapshotId;
  }
  
  public function setSourceSnapshot($sourceSnapshot)
  {
    $this->sourceSnapshot = $sourceSnapshot;
  }
  
  public function getSourceSnapshot()
  {
    return $this->sourceSnapshot;
  }
  
  public function setSourceSnapshotEncryptionKey(CustomerEncryptionKey $sourceSnapshotEncryptionKey)
  {
    $this->sourceSnapshotEncryptionKey = $sourceSnapshotEncryptionKey;
  }
  
  public function getSourceSnapshotEncryptionKey()
  {
    return $this->sourceSnapshotEncryptionKey;
  }
  
  public function setSourceSnapshotId($sourceSnapshotId)
  {
    $this->sourceSnapshotId = $sourceSnapshotId;
  }
  
  public function getSourceSnapshotId()
  {
    return $this->sourceSnapshotId;
  }
  
  public function setSourceStorageObject($sourceStorageObject)
  {
    $this->sourceStorageObject = $sourceStorageObject;
  }
  
  public function getSourceStorageObject()
  {
    return $this->sourceStorageObject;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setStoragePool($storagePool)
  {
    $this->storagePool = $storagePool;
  }
  
  public function getStoragePool()
  {
    return $this->storagePool;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUsers($users)
  {
    $this->users = $users;
  }
  
  public function getUsers()
  {
    return $this->users;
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


class_alias(Disk::class, 'Google_Service_Compute_Disk');

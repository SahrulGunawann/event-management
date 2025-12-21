<?php


namespace Google\Service\Compute;

class AttachedDiskInitializeParams extends \Google\Collection
{
  
  public const ARCHITECTURE_ARCHITECTURE_UNSPECIFIED = 'ARCHITECTURE_UNSPECIFIED';
  
  public const ARCHITECTURE_ARM64 = 'ARM64';
  
  public const ARCHITECTURE_X86_64 = 'X86_64';
  
  public const ON_UPDATE_ACTION_RECREATE_DISK = 'RECREATE_DISK';
  
  public const ON_UPDATE_ACTION_RECREATE_DISK_IF_SOURCE_CHANGED = 'RECREATE_DISK_IF_SOURCE_CHANGED';
  
  public const ON_UPDATE_ACTION_USE_EXISTING_DISK = 'USE_EXISTING_DISK';
  protected $collection_key = 'resourcePolicies';
  
  public $architecture;
  
  public $description;
  
  public $diskName;
  
  public $diskSizeGb;
  
  public $diskType;
  
  public $enableConfidentialCompute;
  
  public $labels;
  
  public $licenses;
  
  public $onUpdateAction;
  
  public $provisionedIops;
  
  public $provisionedThroughput;
  
  public $replicaZones;
  
  public $resourceManagerTags;
  
  public $resourcePolicies;
  
  public $sourceImage;
  protected $sourceImageEncryptionKeyType = CustomerEncryptionKey::class;
  protected $sourceImageEncryptionKeyDataType = '';
  
  public $sourceSnapshot;
  protected $sourceSnapshotEncryptionKeyType = CustomerEncryptionKey::class;
  protected $sourceSnapshotEncryptionKeyDataType = '';
  
  public $storagePool;

  
  public function setArchitecture($architecture)
  {
    $this->architecture = $architecture;
  }
  
  public function getArchitecture()
  {
    return $this->architecture;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDiskName($diskName)
  {
    $this->diskName = $diskName;
  }
  
  public function getDiskName()
  {
    return $this->diskName;
  }
  
  public function setDiskSizeGb($diskSizeGb)
  {
    $this->diskSizeGb = $diskSizeGb;
  }
  
  public function getDiskSizeGb()
  {
    return $this->diskSizeGb;
  }
  
  public function setDiskType($diskType)
  {
    $this->diskType = $diskType;
  }
  
  public function getDiskType()
  {
    return $this->diskType;
  }
  
  public function setEnableConfidentialCompute($enableConfidentialCompute)
  {
    $this->enableConfidentialCompute = $enableConfidentialCompute;
  }
  
  public function getEnableConfidentialCompute()
  {
    return $this->enableConfidentialCompute;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLicenses($licenses)
  {
    $this->licenses = $licenses;
  }
  
  public function getLicenses()
  {
    return $this->licenses;
  }
  
  public function setOnUpdateAction($onUpdateAction)
  {
    $this->onUpdateAction = $onUpdateAction;
  }
  
  public function getOnUpdateAction()
  {
    return $this->onUpdateAction;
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
  
  public function setReplicaZones($replicaZones)
  {
    $this->replicaZones = $replicaZones;
  }
  
  public function getReplicaZones()
  {
    return $this->replicaZones;
  }
  
  public function setResourceManagerTags($resourceManagerTags)
  {
    $this->resourceManagerTags = $resourceManagerTags;
  }
  
  public function getResourceManagerTags()
  {
    return $this->resourceManagerTags;
  }
  
  public function setResourcePolicies($resourcePolicies)
  {
    $this->resourcePolicies = $resourcePolicies;
  }
  
  public function getResourcePolicies()
  {
    return $this->resourcePolicies;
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
  
  public function setStoragePool($storagePool)
  {
    $this->storagePool = $storagePool;
  }
  
  public function getStoragePool()
  {
    return $this->storagePool;
  }
}


class_alias(AttachedDiskInitializeParams::class, 'Google_Service_Compute_AttachedDiskInitializeParams');

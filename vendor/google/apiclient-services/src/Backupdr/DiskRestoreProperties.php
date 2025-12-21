<?php


namespace Google\Service\Backupdr;

class DiskRestoreProperties extends \Google\Collection
{
  
  public const ACCESS_MODE_READ_WRITE_SINGLE = 'READ_WRITE_SINGLE';
  
  public const ACCESS_MODE_READ_WRITE_MANY = 'READ_WRITE_MANY';
  
  public const ACCESS_MODE_READ_ONLY_MANY = 'READ_ONLY_MANY';
  
  public const ARCHITECTURE_ARCHITECTURE_UNSPECIFIED = 'ARCHITECTURE_UNSPECIFIED';
  
  public const ARCHITECTURE_X86_64 = 'X86_64';
  
  public const ARCHITECTURE_ARM64 = 'ARM64';
  protected $collection_key = 'resourcePolicy';
  
  public $accessMode;
  
  public $architecture;
  
  public $description;
  protected $diskEncryptionKeyType = CustomerEncryptionKey::class;
  protected $diskEncryptionKeyDataType = '';
  
  public $enableConfidentialCompute;
  protected $guestOsFeatureType = GuestOsFeature::class;
  protected $guestOsFeatureDataType = 'array';
  
  public $labels;
  
  public $licenses;
  
  public $name;
  
  public $physicalBlockSizeBytes;
  
  public $provisionedIops;
  
  public $provisionedThroughput;
  
  public $resourceManagerTags;
  
  public $resourcePolicy;
  
  public $sizeGb;
  
  public $storagePool;
  
  public $type;

  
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
  
  public function setGuestOsFeature($guestOsFeature)
  {
    $this->guestOsFeature = $guestOsFeature;
  }
  
  public function getGuestOsFeature()
  {
    return $this->guestOsFeature;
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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
  
  public function setResourceManagerTags($resourceManagerTags)
  {
    $this->resourceManagerTags = $resourceManagerTags;
  }
  
  public function getResourceManagerTags()
  {
    return $this->resourceManagerTags;
  }
  
  public function setResourcePolicy($resourcePolicy)
  {
    $this->resourcePolicy = $resourcePolicy;
  }
  
  public function getResourcePolicy()
  {
    return $this->resourcePolicy;
  }
  
  public function setSizeGb($sizeGb)
  {
    $this->sizeGb = $sizeGb;
  }
  
  public function getSizeGb()
  {
    return $this->sizeGb;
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
}


class_alias(DiskRestoreProperties::class, 'Google_Service_Backupdr_DiskRestoreProperties');

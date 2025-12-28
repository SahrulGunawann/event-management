<?php


namespace Google\Service\AIPlatformNotebooks;

class DataDisk extends \Google\Collection
{
  
  public const DISK_ENCRYPTION_DISK_ENCRYPTION_UNSPECIFIED = 'DISK_ENCRYPTION_UNSPECIFIED';
  
  public const DISK_ENCRYPTION_GMEK = 'GMEK';
  
  public const DISK_ENCRYPTION_CMEK = 'CMEK';
  
  public const DISK_TYPE_DISK_TYPE_UNSPECIFIED = 'DISK_TYPE_UNSPECIFIED';
  
  public const DISK_TYPE_PD_STANDARD = 'PD_STANDARD';
  
  public const DISK_TYPE_PD_SSD = 'PD_SSD';
  
  public const DISK_TYPE_PD_BALANCED = 'PD_BALANCED';
  
  public const DISK_TYPE_PD_EXTREME = 'PD_EXTREME';
  
  public const DISK_TYPE_HYPERDISK_BALANCED = 'HYPERDISK_BALANCED';
  protected $collection_key = 'resourcePolicies';
  
  public $diskEncryption;
  
  public $diskSizeGb;
  
  public $diskType;
  
  public $kmsKey;
  
  public $resourcePolicies;

  
  public function setDiskEncryption($diskEncryption)
  {
    $this->diskEncryption = $diskEncryption;
  }
  
  public function getDiskEncryption()
  {
    return $this->diskEncryption;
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
  
  public function setKmsKey($kmsKey)
  {
    $this->kmsKey = $kmsKey;
  }
  
  public function getKmsKey()
  {
    return $this->kmsKey;
  }
  
  public function setResourcePolicies($resourcePolicies)
  {
    $this->resourcePolicies = $resourcePolicies;
  }
  
  public function getResourcePolicies()
  {
    return $this->resourcePolicies;
  }
}


class_alias(DataDisk::class, 'Google_Service_AIPlatformNotebooks_DataDisk');

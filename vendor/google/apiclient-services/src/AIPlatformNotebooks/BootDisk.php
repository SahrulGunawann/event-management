<?php


namespace Google\Service\AIPlatformNotebooks;

class BootDisk extends \Google\Model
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
  
  public $diskEncryption;
  
  public $diskSizeGb;
  
  public $diskType;
  
  public $kmsKey;

  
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
}


class_alias(BootDisk::class, 'Google_Service_AIPlatformNotebooks_BootDisk');

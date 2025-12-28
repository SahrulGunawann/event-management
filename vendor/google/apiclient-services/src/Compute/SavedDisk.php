<?php


namespace Google\Service\Compute;

class SavedDisk extends \Google\Model
{
  
  public const ARCHITECTURE_ARCHITECTURE_UNSPECIFIED = 'ARCHITECTURE_UNSPECIFIED';
  
  public const ARCHITECTURE_ARM64 = 'ARM64';
  
  public const ARCHITECTURE_X86_64 = 'X86_64';
  public const STORAGE_BYTES_STATUS_UPDATING = 'UPDATING';
  public const STORAGE_BYTES_STATUS_UP_TO_DATE = 'UP_TO_DATE';
  
  public $architecture;
  
  public $kind;
  
  public $sourceDisk;
  
  public $storageBytes;
  
  public $storageBytesStatus;

  
  public function setArchitecture($architecture)
  {
    $this->architecture = $architecture;
  }
  
  public function getArchitecture()
  {
    return $this->architecture;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setSourceDisk($sourceDisk)
  {
    $this->sourceDisk = $sourceDisk;
  }
  
  public function getSourceDisk()
  {
    return $this->sourceDisk;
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
}


class_alias(SavedDisk::class, 'Google_Service_Compute_SavedDisk');

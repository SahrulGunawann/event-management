<?php


namespace Google\Service\CloudHealthcare;

class BlobStorageInfo extends \Google\Model
{
  
  public const STORAGE_CLASS_BLOB_STORAGE_CLASS_UNSPECIFIED = 'BLOB_STORAGE_CLASS_UNSPECIFIED';
  
  public const STORAGE_CLASS_STANDARD = 'STANDARD';
  
  public const STORAGE_CLASS_NEARLINE = 'NEARLINE';
  
  public const STORAGE_CLASS_COLDLINE = 'COLDLINE';
  
  public const STORAGE_CLASS_ARCHIVE = 'ARCHIVE';
  
  public $sizeBytes;
  
  public $storageClass;
  
  public $storageClassUpdateTime;

  
  public function setSizeBytes($sizeBytes)
  {
    $this->sizeBytes = $sizeBytes;
  }
  
  public function getSizeBytes()
  {
    return $this->sizeBytes;
  }
  
  public function setStorageClass($storageClass)
  {
    $this->storageClass = $storageClass;
  }
  
  public function getStorageClass()
  {
    return $this->storageClass;
  }
  
  public function setStorageClassUpdateTime($storageClassUpdateTime)
  {
    $this->storageClassUpdateTime = $storageClassUpdateTime;
  }
  
  public function getStorageClassUpdateTime()
  {
    return $this->storageClassUpdateTime;
  }
}


class_alias(BlobStorageInfo::class, 'Google_Service_CloudHealthcare_BlobStorageInfo');

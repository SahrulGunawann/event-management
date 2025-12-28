<?php


namespace Google\Service\CloudHealthcare;

class BlobStorageSettings extends \Google\Model
{
  
  public const BLOB_STORAGE_CLASS_BLOB_STORAGE_CLASS_UNSPECIFIED = 'BLOB_STORAGE_CLASS_UNSPECIFIED';
  
  public const BLOB_STORAGE_CLASS_STANDARD = 'STANDARD';
  
  public const BLOB_STORAGE_CLASS_NEARLINE = 'NEARLINE';
  
  public const BLOB_STORAGE_CLASS_COLDLINE = 'COLDLINE';
  
  public const BLOB_STORAGE_CLASS_ARCHIVE = 'ARCHIVE';
  
  public $blobStorageClass;

  
  public function setBlobStorageClass($blobStorageClass)
  {
    $this->blobStorageClass = $blobStorageClass;
  }
  
  public function getBlobStorageClass()
  {
    return $this->blobStorageClass;
  }
}


class_alias(BlobStorageSettings::class, 'Google_Service_CloudHealthcare_BlobStorageSettings');

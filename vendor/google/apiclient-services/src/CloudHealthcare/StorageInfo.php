<?php


namespace Google\Service\CloudHealthcare;

class StorageInfo extends \Google\Model
{
  protected $blobStorageInfoType = BlobStorageInfo::class;
  protected $blobStorageInfoDataType = '';
  
  public $referencedResource;
  protected $structuredStorageInfoType = StructuredStorageInfo::class;
  protected $structuredStorageInfoDataType = '';

  
  public function setBlobStorageInfo(BlobStorageInfo $blobStorageInfo)
  {
    $this->blobStorageInfo = $blobStorageInfo;
  }
  
  public function getBlobStorageInfo()
  {
    return $this->blobStorageInfo;
  }
  
  public function setReferencedResource($referencedResource)
  {
    $this->referencedResource = $referencedResource;
  }
  
  public function getReferencedResource()
  {
    return $this->referencedResource;
  }
  
  public function setStructuredStorageInfo(StructuredStorageInfo $structuredStorageInfo)
  {
    $this->structuredStorageInfo = $structuredStorageInfo;
  }
  
  public function getStructuredStorageInfo()
  {
    return $this->structuredStorageInfo;
  }
}


class_alias(StorageInfo::class, 'Google_Service_CloudHealthcare_StorageInfo');

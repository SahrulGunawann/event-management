<?php


namespace Google\Service\CloudFunctions;

class GenerateUploadUrlResponse extends \Google\Model
{
  protected $storageSourceType = StorageSource::class;
  protected $storageSourceDataType = '';
  
  public $uploadUrl;

  
  public function setStorageSource(StorageSource $storageSource)
  {
    $this->storageSource = $storageSource;
  }
  
  public function getStorageSource()
  {
    return $this->storageSource;
  }
  
  public function setUploadUrl($uploadUrl)
  {
    $this->uploadUrl = $uploadUrl;
  }
  
  public function getUploadUrl()
  {
    return $this->uploadUrl;
  }
}


class_alias(GenerateUploadUrlResponse::class, 'Google_Service_CloudFunctions_GenerateUploadUrlResponse');

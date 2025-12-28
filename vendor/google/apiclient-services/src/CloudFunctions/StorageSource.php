<?php


namespace Google\Service\CloudFunctions;

class StorageSource extends \Google\Model
{
  
  public $bucket;
  
  public $generation;
  
  public $object;
  
  public $sourceUploadUrl;

  
  public function setBucket($bucket)
  {
    $this->bucket = $bucket;
  }
  
  public function getBucket()
  {
    return $this->bucket;
  }
  
  public function setGeneration($generation)
  {
    $this->generation = $generation;
  }
  
  public function getGeneration()
  {
    return $this->generation;
  }
  
  public function setObject($object)
  {
    $this->object = $object;
  }
  
  public function getObject()
  {
    return $this->object;
  }
  
  public function setSourceUploadUrl($sourceUploadUrl)
  {
    $this->sourceUploadUrl = $sourceUploadUrl;
  }
  
  public function getSourceUploadUrl()
  {
    return $this->sourceUploadUrl;
  }
}


class_alias(StorageSource::class, 'Google_Service_CloudFunctions_StorageSource');

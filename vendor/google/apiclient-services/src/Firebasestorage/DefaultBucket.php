<?php


namespace Google\Service\Firebasestorage;

class DefaultBucket extends \Google\Model
{
  protected $bucketType = Bucket::class;
  protected $bucketDataType = '';
  
  public $location;
  
  public $name;
  
  public $storageClass;

  
  public function setBucket(Bucket $bucket)
  {
    $this->bucket = $bucket;
  }
  
  public function getBucket()
  {
    return $this->bucket;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStorageClass($storageClass)
  {
    $this->storageClass = $storageClass;
  }
  
  public function getStorageClass()
  {
    return $this->storageClass;
  }
}


class_alias(DefaultBucket::class, 'Google_Service_Firebasestorage_DefaultBucket');

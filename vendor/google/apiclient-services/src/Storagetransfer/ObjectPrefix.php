<?php


namespace Google\Service\Storagetransfer;

class ObjectPrefix extends \Google\Model
{
  
  public $bucketName;
  
  public $objectPrefix;

  
  public function setBucketName($bucketName)
  {
    $this->bucketName = $bucketName;
  }
  
  public function getBucketName()
  {
    return $this->bucketName;
  }
  
  public function setObjectPrefix($objectPrefix)
  {
    $this->objectPrefix = $objectPrefix;
  }
  
  public function getObjectPrefix()
  {
    return $this->objectPrefix;
  }
}


class_alias(ObjectPrefix::class, 'Google_Service_Storagetransfer_ObjectPrefix');

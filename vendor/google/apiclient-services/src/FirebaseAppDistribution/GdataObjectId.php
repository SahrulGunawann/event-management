<?php


namespace Google\Service\FirebaseAppDistribution;

class GdataObjectId extends \Google\Model
{
  
  public $bucketName;
  
  public $generation;
  
  public $objectName;

  
  public function setBucketName($bucketName)
  {
    $this->bucketName = $bucketName;
  }
  
  public function getBucketName()
  {
    return $this->bucketName;
  }
  
  public function setGeneration($generation)
  {
    $this->generation = $generation;
  }
  
  public function getGeneration()
  {
    return $this->generation;
  }
  
  public function setObjectName($objectName)
  {
    $this->objectName = $objectName;
  }
  
  public function getObjectName()
  {
    return $this->objectName;
  }
}


class_alias(GdataObjectId::class, 'Google_Service_FirebaseAppDistribution_GdataObjectId');

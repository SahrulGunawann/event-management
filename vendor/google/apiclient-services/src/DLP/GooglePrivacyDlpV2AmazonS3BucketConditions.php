<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2AmazonS3BucketConditions extends \Google\Collection
{
  protected $collection_key = 'objectStorageClasses';
  
  public $bucketTypes;
  
  public $objectStorageClasses;

  
  public function setBucketTypes($bucketTypes)
  {
    $this->bucketTypes = $bucketTypes;
  }
  
  public function getBucketTypes()
  {
    return $this->bucketTypes;
  }
  
  public function setObjectStorageClasses($objectStorageClasses)
  {
    $this->objectStorageClasses = $objectStorageClasses;
  }
  
  public function getObjectStorageClasses()
  {
    return $this->objectStorageClasses;
  }
}


class_alias(GooglePrivacyDlpV2AmazonS3BucketConditions::class, 'Google_Service_DLP_GooglePrivacyDlpV2AmazonS3BucketConditions');

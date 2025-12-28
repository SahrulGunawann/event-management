<?php


namespace Google\Service\Analytics;

class UnsampledReportCloudStorageDownloadDetails extends \Google\Model
{
  
  public $bucketId;
  
  public $objectId;

  
  public function setBucketId($bucketId)
  {
    $this->bucketId = $bucketId;
  }
  
  public function getBucketId()
  {
    return $this->bucketId;
  }
  
  public function setObjectId($objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
  }
}


class_alias(UnsampledReportCloudStorageDownloadDetails::class, 'Google_Service_Analytics_UnsampledReportCloudStorageDownloadDetails');

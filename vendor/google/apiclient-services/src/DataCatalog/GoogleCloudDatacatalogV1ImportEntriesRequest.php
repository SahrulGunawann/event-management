<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1ImportEntriesRequest extends \Google\Model
{
  
  public $gcsBucketPath;
  
  public $jobId;

  
  public function setGcsBucketPath($gcsBucketPath)
  {
    $this->gcsBucketPath = $gcsBucketPath;
  }
  
  public function getGcsBucketPath()
  {
    return $this->gcsBucketPath;
  }
  
  public function setJobId($jobId)
  {
    $this->jobId = $jobId;
  }
  
  public function getJobId()
  {
    return $this->jobId;
  }
}


class_alias(GoogleCloudDatacatalogV1ImportEntriesRequest::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1ImportEntriesRequest');

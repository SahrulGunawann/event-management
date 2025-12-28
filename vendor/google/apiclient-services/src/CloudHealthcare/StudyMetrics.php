<?php


namespace Google\Service\CloudHealthcare;

class StudyMetrics extends \Google\Model
{
  
  public $blobStorageSizeBytes;
  
  public $instanceCount;
  
  public $seriesCount;
  
  public $structuredStorageSizeBytes;
  
  public $study;

  
  public function setBlobStorageSizeBytes($blobStorageSizeBytes)
  {
    $this->blobStorageSizeBytes = $blobStorageSizeBytes;
  }
  
  public function getBlobStorageSizeBytes()
  {
    return $this->blobStorageSizeBytes;
  }
  
  public function setInstanceCount($instanceCount)
  {
    $this->instanceCount = $instanceCount;
  }
  
  public function getInstanceCount()
  {
    return $this->instanceCount;
  }
  
  public function setSeriesCount($seriesCount)
  {
    $this->seriesCount = $seriesCount;
  }
  
  public function getSeriesCount()
  {
    return $this->seriesCount;
  }
  
  public function setStructuredStorageSizeBytes($structuredStorageSizeBytes)
  {
    $this->structuredStorageSizeBytes = $structuredStorageSizeBytes;
  }
  
  public function getStructuredStorageSizeBytes()
  {
    return $this->structuredStorageSizeBytes;
  }
  
  public function setStudy($study)
  {
    $this->study = $study;
  }
  
  public function getStudy()
  {
    return $this->study;
  }
}


class_alias(StudyMetrics::class, 'Google_Service_CloudHealthcare_StudyMetrics');

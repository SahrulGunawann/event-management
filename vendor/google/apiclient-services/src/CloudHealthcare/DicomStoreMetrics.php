<?php


namespace Google\Service\CloudHealthcare;

class DicomStoreMetrics extends \Google\Model
{
  
  public $blobStorageSizeBytes;
  
  public $instanceCount;
  
  public $name;
  
  public $seriesCount;
  
  public $structuredStorageSizeBytes;
  
  public $studyCount;

  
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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
  
  public function setStudyCount($studyCount)
  {
    $this->studyCount = $studyCount;
  }
  
  public function getStudyCount()
  {
    return $this->studyCount;
  }
}


class_alias(DicomStoreMetrics::class, 'Google_Service_CloudHealthcare_DicomStoreMetrics');

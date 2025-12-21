<?php


namespace Google\Service\CloudHealthcare;

class SeriesMetrics extends \Google\Model
{
  
  public $blobStorageSizeBytes;
  
  public $instanceCount;
  
  public $series;
  
  public $structuredStorageSizeBytes;

  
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
  
  public function setSeries($series)
  {
    $this->series = $series;
  }
  
  public function getSeries()
  {
    return $this->series;
  }
  
  public function setStructuredStorageSizeBytes($structuredStorageSizeBytes)
  {
    $this->structuredStorageSizeBytes = $structuredStorageSizeBytes;
  }
  
  public function getStructuredStorageSizeBytes()
  {
    return $this->structuredStorageSizeBytes;
  }
}


class_alias(SeriesMetrics::class, 'Google_Service_CloudHealthcare_SeriesMetrics');

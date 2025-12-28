<?php


namespace Google\Service\CloudHealthcare;

class FhirStoreMetric extends \Google\Model
{
  
  public $count;
  
  public $resourceType;
  
  public $structuredStorageSizeBytes;
  
  public $versionedStorageSizeBytes;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
  
  public function setStructuredStorageSizeBytes($structuredStorageSizeBytes)
  {
    $this->structuredStorageSizeBytes = $structuredStorageSizeBytes;
  }
  
  public function getStructuredStorageSizeBytes()
  {
    return $this->structuredStorageSizeBytes;
  }
  
  public function setVersionedStorageSizeBytes($versionedStorageSizeBytes)
  {
    $this->versionedStorageSizeBytes = $versionedStorageSizeBytes;
  }
  
  public function getVersionedStorageSizeBytes()
  {
    return $this->versionedStorageSizeBytes;
  }
}


class_alias(FhirStoreMetric::class, 'Google_Service_CloudHealthcare_FhirStoreMetric');

<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1FhirStoreSource extends \Google\Collection
{
  protected $collection_key = 'resourceTypes';
  
  public $fhirStore;
  
  public $gcsStagingDir;
  
  public $resourceTypes;
  
  public $updateFromLatestPredefinedSchema;

  
  public function setFhirStore($fhirStore)
  {
    $this->fhirStore = $fhirStore;
  }
  
  public function getFhirStore()
  {
    return $this->fhirStore;
  }
  
  public function setGcsStagingDir($gcsStagingDir)
  {
    $this->gcsStagingDir = $gcsStagingDir;
  }
  
  public function getGcsStagingDir()
  {
    return $this->gcsStagingDir;
  }
  
  public function setResourceTypes($resourceTypes)
  {
    $this->resourceTypes = $resourceTypes;
  }
  
  public function getResourceTypes()
  {
    return $this->resourceTypes;
  }
  
  public function setUpdateFromLatestPredefinedSchema($updateFromLatestPredefinedSchema)
  {
    $this->updateFromLatestPredefinedSchema = $updateFromLatestPredefinedSchema;
  }
  
  public function getUpdateFromLatestPredefinedSchema()
  {
    return $this->updateFromLatestPredefinedSchema;
  }
}


class_alias(GoogleCloudDiscoveryengineV1FhirStoreSource::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1FhirStoreSource');

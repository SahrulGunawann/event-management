<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaFhirStoreSource extends \Google\Model
{
  
  public $fhirStore;
  
  public $gcsStagingDir;

  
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
}


class_alias(GoogleCloudDiscoveryengineV1betaFhirStoreSource::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaFhirStoreSource');

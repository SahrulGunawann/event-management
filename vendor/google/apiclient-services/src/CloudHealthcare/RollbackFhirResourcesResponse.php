<?php


namespace Google\Service\CloudHealthcare;

class RollbackFhirResourcesResponse extends \Google\Model
{
  
  public $fhirStore;

  
  public function setFhirStore($fhirStore)
  {
    $this->fhirStore = $fhirStore;
  }
  
  public function getFhirStore()
  {
    return $this->fhirStore;
  }
}


class_alias(RollbackFhirResourcesResponse::class, 'Google_Service_CloudHealthcare_RollbackFhirResourcesResponse');

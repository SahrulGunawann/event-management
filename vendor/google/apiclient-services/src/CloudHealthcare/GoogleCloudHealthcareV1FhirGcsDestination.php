<?php


namespace Google\Service\CloudHealthcare;

class GoogleCloudHealthcareV1FhirGcsDestination extends \Google\Model
{
  
  public $uriPrefix;

  
  public function setUriPrefix($uriPrefix)
  {
    $this->uriPrefix = $uriPrefix;
  }
  
  public function getUriPrefix()
  {
    return $this->uriPrefix;
  }
}


class_alias(GoogleCloudHealthcareV1FhirGcsDestination::class, 'Google_Service_CloudHealthcare_GoogleCloudHealthcareV1FhirGcsDestination');

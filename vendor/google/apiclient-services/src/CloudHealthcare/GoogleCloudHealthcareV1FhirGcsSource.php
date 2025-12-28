<?php


namespace Google\Service\CloudHealthcare;

class GoogleCloudHealthcareV1FhirGcsSource extends \Google\Model
{
  
  public $uri;

  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(GoogleCloudHealthcareV1FhirGcsSource::class, 'Google_Service_CloudHealthcare_GoogleCloudHealthcareV1FhirGcsSource');

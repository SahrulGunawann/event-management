<?php


namespace Google\Service\CloudHealthcare;

class GoogleCloudHealthcareV1ConsentGcsDestination extends \Google\Model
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


class_alias(GoogleCloudHealthcareV1ConsentGcsDestination::class, 'Google_Service_CloudHealthcare_GoogleCloudHealthcareV1ConsentGcsDestination');

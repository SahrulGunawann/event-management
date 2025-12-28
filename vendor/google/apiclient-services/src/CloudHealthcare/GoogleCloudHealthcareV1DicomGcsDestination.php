<?php


namespace Google\Service\CloudHealthcare;

class GoogleCloudHealthcareV1DicomGcsDestination extends \Google\Model
{
  
  public $mimeType;
  
  public $uriPrefix;

  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
  
  public function setUriPrefix($uriPrefix)
  {
    $this->uriPrefix = $uriPrefix;
  }
  
  public function getUriPrefix()
  {
    return $this->uriPrefix;
  }
}


class_alias(GoogleCloudHealthcareV1DicomGcsDestination::class, 'Google_Service_CloudHealthcare_GoogleCloudHealthcareV1DicomGcsDestination');

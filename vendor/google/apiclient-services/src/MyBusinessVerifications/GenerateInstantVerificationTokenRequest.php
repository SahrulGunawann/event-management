<?php


namespace Google\Service\MyBusinessVerifications;

class GenerateInstantVerificationTokenRequest extends \Google\Model
{
  protected $locationDataType = LocationData::class;
  protected $locationDataDataType = '';
  
  public $locationId;

  
  public function setLocationData(LocationData $locationData)
  {
    $this->locationData = $locationData;
  }
  
  public function getLocationData()
  {
    return $this->locationData;
  }
  
  public function setLocationId($locationId)
  {
    $this->locationId = $locationId;
  }
  
  public function getLocationId()
  {
    return $this->locationId;
  }
}


class_alias(GenerateInstantVerificationTokenRequest::class, 'Google_Service_MyBusinessVerifications_GenerateInstantVerificationTokenRequest');

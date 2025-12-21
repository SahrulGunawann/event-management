<?php


namespace Google\Service\MyBusinessVerifications;

class GenerateVerificationTokenRequest extends \Google\Model
{
  protected $locationType = Location::class;
  protected $locationDataType = '';

  
  public function setLocation(Location $location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
}


class_alias(GenerateVerificationTokenRequest::class, 'Google_Service_MyBusinessVerifications_GenerateVerificationTokenRequest');

<?php


namespace Google\Service\MyBusinessBusinessInformation;

class GoogleLocation extends \Google\Model
{
  protected $locationType = Location::class;
  protected $locationDataType = '';
  
  public $name;
  
  public $requestAdminRightsUri;

  
  public function setLocation(Location $location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRequestAdminRightsUri($requestAdminRightsUri)
  {
    $this->requestAdminRightsUri = $requestAdminRightsUri;
  }
  
  public function getRequestAdminRightsUri()
  {
    return $this->requestAdminRightsUri;
  }
}


class_alias(GoogleLocation::class, 'Google_Service_MyBusinessBusinessInformation_GoogleLocation');

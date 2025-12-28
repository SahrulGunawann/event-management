<?php


namespace Google\Service\MyBusinessAccountManagement;

class TargetLocation extends \Google\Model
{
  
  public $address;
  
  public $locationName;

  
  public function setAddress($address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setLocationName($locationName)
  {
    $this->locationName = $locationName;
  }
  
  public function getLocationName()
  {
    return $this->locationName;
  }
}


class_alias(TargetLocation::class, 'Google_Service_MyBusinessAccountManagement_TargetLocation');

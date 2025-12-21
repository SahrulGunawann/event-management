<?php


namespace Google\Service\Dfareporting;

class OfflineUserAddressInfo extends \Google\Model
{
  
  public $city;
  
  public $countryCode;
  
  public $hashedFirstName;
  
  public $hashedLastName;
  
  public $hashedStreetAddress;
  
  public $postalCode;
  
  public $state;

  
  public function setCity($city)
  {
    $this->city = $city;
  }
  
  public function getCity()
  {
    return $this->city;
  }
  
  public function setCountryCode($countryCode)
  {
    $this->countryCode = $countryCode;
  }
  
  public function getCountryCode()
  {
    return $this->countryCode;
  }
  
  public function setHashedFirstName($hashedFirstName)
  {
    $this->hashedFirstName = $hashedFirstName;
  }
  
  public function getHashedFirstName()
  {
    return $this->hashedFirstName;
  }
  
  public function setHashedLastName($hashedLastName)
  {
    $this->hashedLastName = $hashedLastName;
  }
  
  public function getHashedLastName()
  {
    return $this->hashedLastName;
  }
  
  public function setHashedStreetAddress($hashedStreetAddress)
  {
    $this->hashedStreetAddress = $hashedStreetAddress;
  }
  
  public function getHashedStreetAddress()
  {
    return $this->hashedStreetAddress;
  }
  
  public function setPostalCode($postalCode)
  {
    $this->postalCode = $postalCode;
  }
  
  public function getPostalCode()
  {
    return $this->postalCode;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(OfflineUserAddressInfo::class, 'Google_Service_Dfareporting_OfflineUserAddressInfo');

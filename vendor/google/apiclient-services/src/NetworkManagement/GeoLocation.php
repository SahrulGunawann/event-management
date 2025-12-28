<?php


namespace Google\Service\NetworkManagement;

class GeoLocation extends \Google\Model
{
  
  public $country;
  
  public $formattedAddress;

  
  public function setCountry($country)
  {
    $this->country = $country;
  }
  
  public function getCountry()
  {
    return $this->country;
  }
  
  public function setFormattedAddress($formattedAddress)
  {
    $this->formattedAddress = $formattedAddress;
  }
  
  public function getFormattedAddress()
  {
    return $this->formattedAddress;
  }
}


class_alias(GeoLocation::class, 'Google_Service_NetworkManagement_GeoLocation');

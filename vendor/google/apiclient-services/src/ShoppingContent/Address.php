<?php


namespace Google\Service\ShoppingContent;

class Address extends \Google\Model
{
  
  public $administrativeArea;
  
  public $city;
  
  public $country;
  
  public $postalCode;
  
  public $streetAddress;

  
  public function setAdministrativeArea($administrativeArea)
  {
    $this->administrativeArea = $administrativeArea;
  }
  
  public function getAdministrativeArea()
  {
    return $this->administrativeArea;
  }
  
  public function setCity($city)
  {
    $this->city = $city;
  }
  
  public function getCity()
  {
    return $this->city;
  }
  
  public function setCountry($country)
  {
    $this->country = $country;
  }
  
  public function getCountry()
  {
    return $this->country;
  }
  
  public function setPostalCode($postalCode)
  {
    $this->postalCode = $postalCode;
  }
  
  public function getPostalCode()
  {
    return $this->postalCode;
  }
  
  public function setStreetAddress($streetAddress)
  {
    $this->streetAddress = $streetAddress;
  }
  
  public function getStreetAddress()
  {
    return $this->streetAddress;
  }
}


class_alias(Address::class, 'Google_Service_ShoppingContent_Address');

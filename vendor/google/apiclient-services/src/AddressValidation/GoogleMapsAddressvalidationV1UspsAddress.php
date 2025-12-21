<?php


namespace Google\Service\AddressValidation;

class GoogleMapsAddressvalidationV1UspsAddress extends \Google\Model
{
  
  public $city;
  
  public $cityStateZipAddressLine;
  
  public $firm;
  
  public $firstAddressLine;
  
  public $secondAddressLine;
  
  public $state;
  
  public $urbanization;
  
  public $zipCode;
  
  public $zipCodeExtension;

  
  public function setCity($city)
  {
    $this->city = $city;
  }
  
  public function getCity()
  {
    return $this->city;
  }
  
  public function setCityStateZipAddressLine($cityStateZipAddressLine)
  {
    $this->cityStateZipAddressLine = $cityStateZipAddressLine;
  }
  
  public function getCityStateZipAddressLine()
  {
    return $this->cityStateZipAddressLine;
  }
  
  public function setFirm($firm)
  {
    $this->firm = $firm;
  }
  
  public function getFirm()
  {
    return $this->firm;
  }
  
  public function setFirstAddressLine($firstAddressLine)
  {
    $this->firstAddressLine = $firstAddressLine;
  }
  
  public function getFirstAddressLine()
  {
    return $this->firstAddressLine;
  }
  
  public function setSecondAddressLine($secondAddressLine)
  {
    $this->secondAddressLine = $secondAddressLine;
  }
  
  public function getSecondAddressLine()
  {
    return $this->secondAddressLine;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUrbanization($urbanization)
  {
    $this->urbanization = $urbanization;
  }
  
  public function getUrbanization()
  {
    return $this->urbanization;
  }
  
  public function setZipCode($zipCode)
  {
    $this->zipCode = $zipCode;
  }
  
  public function getZipCode()
  {
    return $this->zipCode;
  }
  
  public function setZipCodeExtension($zipCodeExtension)
  {
    $this->zipCodeExtension = $zipCodeExtension;
  }
  
  public function getZipCodeExtension()
  {
    return $this->zipCodeExtension;
  }
}


class_alias(GoogleMapsAddressvalidationV1UspsAddress::class, 'Google_Service_AddressValidation_GoogleMapsAddressvalidationV1UspsAddress');

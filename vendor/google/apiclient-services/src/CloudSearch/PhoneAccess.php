<?php


namespace Google\Service\CloudSearch;

class PhoneAccess extends \Google\Model
{
  
  public $formattedPhoneNumber;
  
  public $languageCode;
  
  public $phoneNumber;
  
  public $pin;
  
  public $regionCode;

  
  public function setFormattedPhoneNumber($formattedPhoneNumber)
  {
    $this->formattedPhoneNumber = $formattedPhoneNumber;
  }
  
  public function getFormattedPhoneNumber()
  {
    return $this->formattedPhoneNumber;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setPhoneNumber($phoneNumber)
  {
    $this->phoneNumber = $phoneNumber;
  }
  
  public function getPhoneNumber()
  {
    return $this->phoneNumber;
  }
  
  public function setPin($pin)
  {
    $this->pin = $pin;
  }
  
  public function getPin()
  {
    return $this->pin;
  }
  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
}


class_alias(PhoneAccess::class, 'Google_Service_CloudSearch_PhoneAccess');

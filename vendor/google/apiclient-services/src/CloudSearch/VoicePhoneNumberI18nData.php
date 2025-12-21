<?php


namespace Google\Service\CloudSearch;

class VoicePhoneNumberI18nData extends \Google\Model
{
  
  public $countryCode;
  
  public $internationalNumber;
  
  public $isValid;
  
  public $nationalNumber;
  
  public $regionCode;
  
  public $validationResult;

  
  public function setCountryCode($countryCode)
  {
    $this->countryCode = $countryCode;
  }
  
  public function getCountryCode()
  {
    return $this->countryCode;
  }
  
  public function setInternationalNumber($internationalNumber)
  {
    $this->internationalNumber = $internationalNumber;
  }
  
  public function getInternationalNumber()
  {
    return $this->internationalNumber;
  }
  
  public function setIsValid($isValid)
  {
    $this->isValid = $isValid;
  }
  
  public function getIsValid()
  {
    return $this->isValid;
  }
  
  public function setNationalNumber($nationalNumber)
  {
    $this->nationalNumber = $nationalNumber;
  }
  
  public function getNationalNumber()
  {
    return $this->nationalNumber;
  }
  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
  
  public function setValidationResult($validationResult)
  {
    $this->validationResult = $validationResult;
  }
  
  public function getValidationResult()
  {
    return $this->validationResult;
  }
}


class_alias(VoicePhoneNumberI18nData::class, 'Google_Service_CloudSearch_VoicePhoneNumberI18nData');

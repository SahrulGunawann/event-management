<?php


namespace Google\Service\AddressValidation;

class GoogleMapsAddressvalidationV1ValidateAddressRequest extends \Google\Model
{
  protected $addressType = GoogleTypePostalAddress::class;
  protected $addressDataType = '';
  
  public $enableUspsCass;
  protected $languageOptionsType = GoogleMapsAddressvalidationV1LanguageOptions::class;
  protected $languageOptionsDataType = '';
  
  public $previousResponseId;
  
  public $sessionToken;

  
  public function setAddress(GoogleTypePostalAddress $address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setEnableUspsCass($enableUspsCass)
  {
    $this->enableUspsCass = $enableUspsCass;
  }
  
  public function getEnableUspsCass()
  {
    return $this->enableUspsCass;
  }
  
  public function setLanguageOptions(GoogleMapsAddressvalidationV1LanguageOptions $languageOptions)
  {
    $this->languageOptions = $languageOptions;
  }
  
  public function getLanguageOptions()
  {
    return $this->languageOptions;
  }
  
  public function setPreviousResponseId($previousResponseId)
  {
    $this->previousResponseId = $previousResponseId;
  }
  
  public function getPreviousResponseId()
  {
    return $this->previousResponseId;
  }
  
  public function setSessionToken($sessionToken)
  {
    $this->sessionToken = $sessionToken;
  }
  
  public function getSessionToken()
  {
    return $this->sessionToken;
  }
}


class_alias(GoogleMapsAddressvalidationV1ValidateAddressRequest::class, 'Google_Service_AddressValidation_GoogleMapsAddressvalidationV1ValidateAddressRequest');

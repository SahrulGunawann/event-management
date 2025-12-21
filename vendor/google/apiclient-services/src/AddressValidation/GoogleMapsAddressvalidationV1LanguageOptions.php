<?php


namespace Google\Service\AddressValidation;

class GoogleMapsAddressvalidationV1LanguageOptions extends \Google\Model
{
  
  public $returnEnglishLatinAddress;

  
  public function setReturnEnglishLatinAddress($returnEnglishLatinAddress)
  {
    $this->returnEnglishLatinAddress = $returnEnglishLatinAddress;
  }
  
  public function getReturnEnglishLatinAddress()
  {
    return $this->returnEnglishLatinAddress;
  }
}


class_alias(GoogleMapsAddressvalidationV1LanguageOptions::class, 'Google_Service_AddressValidation_GoogleMapsAddressvalidationV1LanguageOptions');

<?php


namespace Google\Service\AddressValidation;

class GoogleMapsAddressvalidationV1PlusCode extends \Google\Model
{
  
  public $compoundCode;
  
  public $globalCode;

  
  public function setCompoundCode($compoundCode)
  {
    $this->compoundCode = $compoundCode;
  }
  
  public function getCompoundCode()
  {
    return $this->compoundCode;
  }
  
  public function setGlobalCode($globalCode)
  {
    $this->globalCode = $globalCode;
  }
  
  public function getGlobalCode()
  {
    return $this->globalCode;
  }
}


class_alias(GoogleMapsAddressvalidationV1PlusCode::class, 'Google_Service_AddressValidation_GoogleMapsAddressvalidationV1PlusCode');

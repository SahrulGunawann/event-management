<?php


namespace Google\Service\AddressValidation;

class GoogleMapsAddressvalidationV1AddressMetadata extends \Google\Model
{
  
  public $business;
  
  public $poBox;
  
  public $residential;

  
  public function setBusiness($business)
  {
    $this->business = $business;
  }
  
  public function getBusiness()
  {
    return $this->business;
  }
  
  public function setPoBox($poBox)
  {
    $this->poBox = $poBox;
  }
  
  public function getPoBox()
  {
    return $this->poBox;
  }
  
  public function setResidential($residential)
  {
    $this->residential = $residential;
  }
  
  public function getResidential()
  {
    return $this->residential;
  }
}


class_alias(GoogleMapsAddressvalidationV1AddressMetadata::class, 'Google_Service_AddressValidation_GoogleMapsAddressvalidationV1AddressMetadata');

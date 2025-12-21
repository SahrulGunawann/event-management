<?php


namespace Google\Service\AddressValidation;

class GoogleMapsAddressvalidationV1Address extends \Google\Collection
{
  protected $collection_key = 'unresolvedTokens';
  protected $addressComponentsType = GoogleMapsAddressvalidationV1AddressComponent::class;
  protected $addressComponentsDataType = 'array';
  
  public $formattedAddress;
  
  public $missingComponentTypes;
  protected $postalAddressType = GoogleTypePostalAddress::class;
  protected $postalAddressDataType = '';
  
  public $unconfirmedComponentTypes;
  
  public $unresolvedTokens;

  
  public function setAddressComponents($addressComponents)
  {
    $this->addressComponents = $addressComponents;
  }
  
  public function getAddressComponents()
  {
    return $this->addressComponents;
  }
  
  public function setFormattedAddress($formattedAddress)
  {
    $this->formattedAddress = $formattedAddress;
  }
  
  public function getFormattedAddress()
  {
    return $this->formattedAddress;
  }
  
  public function setMissingComponentTypes($missingComponentTypes)
  {
    $this->missingComponentTypes = $missingComponentTypes;
  }
  
  public function getMissingComponentTypes()
  {
    return $this->missingComponentTypes;
  }
  
  public function setPostalAddress(GoogleTypePostalAddress $postalAddress)
  {
    $this->postalAddress = $postalAddress;
  }
  
  public function getPostalAddress()
  {
    return $this->postalAddress;
  }
  
  public function setUnconfirmedComponentTypes($unconfirmedComponentTypes)
  {
    $this->unconfirmedComponentTypes = $unconfirmedComponentTypes;
  }
  
  public function getUnconfirmedComponentTypes()
  {
    return $this->unconfirmedComponentTypes;
  }
  
  public function setUnresolvedTokens($unresolvedTokens)
  {
    $this->unresolvedTokens = $unresolvedTokens;
  }
  
  public function getUnresolvedTokens()
  {
    return $this->unresolvedTokens;
  }
}


class_alias(GoogleMapsAddressvalidationV1Address::class, 'Google_Service_AddressValidation_GoogleMapsAddressvalidationV1Address');

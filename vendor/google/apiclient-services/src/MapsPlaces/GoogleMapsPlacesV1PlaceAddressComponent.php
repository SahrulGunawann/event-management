<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1PlaceAddressComponent extends \Google\Collection
{
  protected $collection_key = 'types';
  
  public $languageCode;
  
  public $longText;
  
  public $shortText;
  
  public $types;

  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setLongText($longText)
  {
    $this->longText = $longText;
  }
  
  public function getLongText()
  {
    return $this->longText;
  }
  
  public function setShortText($shortText)
  {
    $this->shortText = $shortText;
  }
  
  public function getShortText()
  {
    return $this->shortText;
  }
  
  public function setTypes($types)
  {
    $this->types = $types;
  }
  
  public function getTypes()
  {
    return $this->types;
  }
}


class_alias(GoogleMapsPlacesV1PlaceAddressComponent::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1PlaceAddressComponent');

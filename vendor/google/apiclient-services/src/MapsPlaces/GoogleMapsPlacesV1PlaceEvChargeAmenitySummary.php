<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1PlaceEvChargeAmenitySummary extends \Google\Model
{
  protected $coffeeType = GoogleMapsPlacesV1ContentBlock::class;
  protected $coffeeDataType = '';
  protected $disclosureTextType = GoogleTypeLocalizedText::class;
  protected $disclosureTextDataType = '';
  
  public $flagContentUri;
  protected $overviewType = GoogleMapsPlacesV1ContentBlock::class;
  protected $overviewDataType = '';
  protected $restaurantType = GoogleMapsPlacesV1ContentBlock::class;
  protected $restaurantDataType = '';
  protected $storeType = GoogleMapsPlacesV1ContentBlock::class;
  protected $storeDataType = '';

  
  public function setCoffee(GoogleMapsPlacesV1ContentBlock $coffee)
  {
    $this->coffee = $coffee;
  }
  
  public function getCoffee()
  {
    return $this->coffee;
  }
  
  public function setDisclosureText(GoogleTypeLocalizedText $disclosureText)
  {
    $this->disclosureText = $disclosureText;
  }
  
  public function getDisclosureText()
  {
    return $this->disclosureText;
  }
  
  public function setFlagContentUri($flagContentUri)
  {
    $this->flagContentUri = $flagContentUri;
  }
  
  public function getFlagContentUri()
  {
    return $this->flagContentUri;
  }
  
  public function setOverview(GoogleMapsPlacesV1ContentBlock $overview)
  {
    $this->overview = $overview;
  }
  
  public function getOverview()
  {
    return $this->overview;
  }
  
  public function setRestaurant(GoogleMapsPlacesV1ContentBlock $restaurant)
  {
    $this->restaurant = $restaurant;
  }
  
  public function getRestaurant()
  {
    return $this->restaurant;
  }
  
  public function setStore(GoogleMapsPlacesV1ContentBlock $store)
  {
    $this->store = $store;
  }
  
  public function getStore()
  {
    return $this->store;
  }
}


class_alias(GoogleMapsPlacesV1PlaceEvChargeAmenitySummary::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1PlaceEvChargeAmenitySummary');

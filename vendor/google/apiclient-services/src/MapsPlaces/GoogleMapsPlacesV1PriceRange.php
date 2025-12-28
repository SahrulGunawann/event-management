<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1PriceRange extends \Google\Model
{
  protected $endPriceType = GoogleTypeMoney::class;
  protected $endPriceDataType = '';
  protected $startPriceType = GoogleTypeMoney::class;
  protected $startPriceDataType = '';

  
  public function setEndPrice(GoogleTypeMoney $endPrice)
  {
    $this->endPrice = $endPrice;
  }
  
  public function getEndPrice()
  {
    return $this->endPrice;
  }
  
  public function setStartPrice(GoogleTypeMoney $startPrice)
  {
    $this->startPrice = $startPrice;
  }
  
  public function getStartPrice()
  {
    return $this->startPrice;
  }
}


class_alias(GoogleMapsPlacesV1PriceRange::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1PriceRange');

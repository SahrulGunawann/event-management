<?php


namespace Google\Service\ShoppingContent;

class Headers extends \Google\Collection
{
  protected $collection_key = 'weights';
  protected $locationsType = LocationIdSet::class;
  protected $locationsDataType = 'array';
  
  public $numberOfItems;
  
  public $postalCodeGroupNames;
  protected $pricesType = Price::class;
  protected $pricesDataType = 'array';
  protected $weightsType = Weight::class;
  protected $weightsDataType = 'array';

  
  public function setLocations($locations)
  {
    $this->locations = $locations;
  }
  
  public function getLocations()
  {
    return $this->locations;
  }
  
  public function setNumberOfItems($numberOfItems)
  {
    $this->numberOfItems = $numberOfItems;
  }
  
  public function getNumberOfItems()
  {
    return $this->numberOfItems;
  }
  
  public function setPostalCodeGroupNames($postalCodeGroupNames)
  {
    $this->postalCodeGroupNames = $postalCodeGroupNames;
  }
  
  public function getPostalCodeGroupNames()
  {
    return $this->postalCodeGroupNames;
  }
  
  public function setPrices($prices)
  {
    $this->prices = $prices;
  }
  
  public function getPrices()
  {
    return $this->prices;
  }
  
  public function setWeights($weights)
  {
    $this->weights = $weights;
  }
  
  public function getWeights()
  {
    return $this->weights;
  }
}


class_alias(Headers::class, 'Google_Service_ShoppingContent_Headers');

<?php


namespace Google\Service\ShoppingContent;

class ProductShipping extends \Google\Model
{
  
  public $country;
  
  public $locationGroupName;
  
  public $locationId;
  
  public $maxHandlingTime;
  
  public $maxTransitTime;
  
  public $minHandlingTime;
  
  public $minTransitTime;
  
  public $postalCode;
  protected $priceType = Price::class;
  protected $priceDataType = '';
  
  public $region;
  
  public $service;

  
  public function setCountry($country)
  {
    $this->country = $country;
  }
  
  public function getCountry()
  {
    return $this->country;
  }
  
  public function setLocationGroupName($locationGroupName)
  {
    $this->locationGroupName = $locationGroupName;
  }
  
  public function getLocationGroupName()
  {
    return $this->locationGroupName;
  }
  
  public function setLocationId($locationId)
  {
    $this->locationId = $locationId;
  }
  
  public function getLocationId()
  {
    return $this->locationId;
  }
  
  public function setMaxHandlingTime($maxHandlingTime)
  {
    $this->maxHandlingTime = $maxHandlingTime;
  }
  
  public function getMaxHandlingTime()
  {
    return $this->maxHandlingTime;
  }
  
  public function setMaxTransitTime($maxTransitTime)
  {
    $this->maxTransitTime = $maxTransitTime;
  }
  
  public function getMaxTransitTime()
  {
    return $this->maxTransitTime;
  }
  
  public function setMinHandlingTime($minHandlingTime)
  {
    $this->minHandlingTime = $minHandlingTime;
  }
  
  public function getMinHandlingTime()
  {
    return $this->minHandlingTime;
  }
  
  public function setMinTransitTime($minTransitTime)
  {
    $this->minTransitTime = $minTransitTime;
  }
  
  public function getMinTransitTime()
  {
    return $this->minTransitTime;
  }
  
  public function setPostalCode($postalCode)
  {
    $this->postalCode = $postalCode;
  }
  
  public function getPostalCode()
  {
    return $this->postalCode;
  }
  
  public function setPrice(Price $price)
  {
    $this->price = $price;
  }
  
  public function getPrice()
  {
    return $this->price;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
}


class_alias(ProductShipping::class, 'Google_Service_ShoppingContent_ProductShipping');

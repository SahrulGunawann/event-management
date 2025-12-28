<?php


namespace Google\Service\ShoppingContent;

class FreeShippingThreshold extends \Google\Model
{
  
  public $country;
  protected $priceThresholdType = Price::class;
  protected $priceThresholdDataType = '';

  
  public function setCountry($country)
  {
    $this->country = $country;
  }
  
  public function getCountry()
  {
    return $this->country;
  }
  
  public function setPriceThreshold(Price $priceThreshold)
  {
    $this->priceThreshold = $priceThreshold;
  }
  
  public function getPriceThreshold()
  {
    return $this->priceThreshold;
  }
}


class_alias(FreeShippingThreshold::class, 'Google_Service_ShoppingContent_FreeShippingThreshold');

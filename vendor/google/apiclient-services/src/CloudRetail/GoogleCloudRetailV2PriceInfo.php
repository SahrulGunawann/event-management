<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2PriceInfo extends \Google\Model
{
  
  public $cost;
  
  public $currencyCode;
  
  public $originalPrice;
  
  public $price;
  
  public $priceEffectiveTime;
  
  public $priceExpireTime;
  protected $priceRangeType = GoogleCloudRetailV2PriceInfoPriceRange::class;
  protected $priceRangeDataType = '';

  
  public function setCost($cost)
  {
    $this->cost = $cost;
  }
  
  public function getCost()
  {
    return $this->cost;
  }
  
  public function setCurrencyCode($currencyCode)
  {
    $this->currencyCode = $currencyCode;
  }
  
  public function getCurrencyCode()
  {
    return $this->currencyCode;
  }
  
  public function setOriginalPrice($originalPrice)
  {
    $this->originalPrice = $originalPrice;
  }
  
  public function getOriginalPrice()
  {
    return $this->originalPrice;
  }
  
  public function setPrice($price)
  {
    $this->price = $price;
  }
  
  public function getPrice()
  {
    return $this->price;
  }
  
  public function setPriceEffectiveTime($priceEffectiveTime)
  {
    $this->priceEffectiveTime = $priceEffectiveTime;
  }
  
  public function getPriceEffectiveTime()
  {
    return $this->priceEffectiveTime;
  }
  
  public function setPriceExpireTime($priceExpireTime)
  {
    $this->priceExpireTime = $priceExpireTime;
  }
  
  public function getPriceExpireTime()
  {
    return $this->priceExpireTime;
  }
  
  public function setPriceRange(GoogleCloudRetailV2PriceInfoPriceRange $priceRange)
  {
    $this->priceRange = $priceRange;
  }
  
  public function getPriceRange()
  {
    return $this->priceRange;
  }
}


class_alias(GoogleCloudRetailV2PriceInfo::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2PriceInfo');

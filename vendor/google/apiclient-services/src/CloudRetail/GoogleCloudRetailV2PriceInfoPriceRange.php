<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2PriceInfoPriceRange extends \Google\Model
{
  protected $originalPriceType = GoogleCloudRetailV2Interval::class;
  protected $originalPriceDataType = '';
  protected $priceType = GoogleCloudRetailV2Interval::class;
  protected $priceDataType = '';

  
  public function setOriginalPrice(GoogleCloudRetailV2Interval $originalPrice)
  {
    $this->originalPrice = $originalPrice;
  }
  
  public function getOriginalPrice()
  {
    return $this->originalPrice;
  }
  
  public function setPrice(GoogleCloudRetailV2Interval $price)
  {
    $this->price = $price;
  }
  
  public function getPrice()
  {
    return $this->price;
  }
}


class_alias(GoogleCloudRetailV2PriceInfoPriceRange::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2PriceInfoPriceRange');

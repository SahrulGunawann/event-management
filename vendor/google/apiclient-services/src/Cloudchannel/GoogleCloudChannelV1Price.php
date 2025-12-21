<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1Price extends \Google\Collection
{
  protected $collection_key = 'discountComponents';
  protected $basePriceType = GoogleTypeMoney::class;
  protected $basePriceDataType = '';
  
  public $discount;
  protected $discountComponentsType = GoogleCloudChannelV1DiscountComponent::class;
  protected $discountComponentsDataType = 'array';
  protected $effectivePriceType = GoogleTypeMoney::class;
  protected $effectivePriceDataType = '';
  
  public $externalPriceUri;
  protected $pricePeriodType = GoogleCloudChannelV1Period::class;
  protected $pricePeriodDataType = '';

  
  public function setBasePrice(GoogleTypeMoney $basePrice)
  {
    $this->basePrice = $basePrice;
  }
  
  public function getBasePrice()
  {
    return $this->basePrice;
  }
  public function setDiscount($discount)
  {
    $this->discount = $discount;
  }
  public function getDiscount()
  {
    return $this->discount;
  }
  
  public function setDiscountComponents($discountComponents)
  {
    $this->discountComponents = $discountComponents;
  }
  
  public function getDiscountComponents()
  {
    return $this->discountComponents;
  }
  
  public function setEffectivePrice(GoogleTypeMoney $effectivePrice)
  {
    $this->effectivePrice = $effectivePrice;
  }
  
  public function getEffectivePrice()
  {
    return $this->effectivePrice;
  }
  
  public function setExternalPriceUri($externalPriceUri)
  {
    $this->externalPriceUri = $externalPriceUri;
  }
  
  public function getExternalPriceUri()
  {
    return $this->externalPriceUri;
  }
  
  public function setPricePeriod(GoogleCloudChannelV1Period $pricePeriod)
  {
    $this->pricePeriod = $pricePeriod;
  }
  
  public function getPricePeriod()
  {
    return $this->pricePeriod;
  }
}


class_alias(GoogleCloudChannelV1Price::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1Price');

<?php


namespace Google\Service\AndroidPublisher;

class ConvertedRegionPrice extends \Google\Model
{
  protected $priceType = Money::class;
  protected $priceDataType = '';
  
  public $regionCode;
  protected $taxAmountType = Money::class;
  protected $taxAmountDataType = '';

  
  public function setPrice(Money $price)
  {
    $this->price = $price;
  }
  
  public function getPrice()
  {
    return $this->price;
  }
  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
  
  public function setTaxAmount(Money $taxAmount)
  {
    $this->taxAmount = $taxAmount;
  }
  
  public function getTaxAmount()
  {
    return $this->taxAmount;
  }
}


class_alias(ConvertedRegionPrice::class, 'Google_Service_AndroidPublisher_ConvertedRegionPrice');

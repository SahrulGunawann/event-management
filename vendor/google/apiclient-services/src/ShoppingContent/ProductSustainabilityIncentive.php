<?php


namespace Google\Service\ShoppingContent;

class ProductSustainabilityIncentive extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_EV_TAX_CREDIT = 'EV_TAX_CREDIT';
  
  public const TYPE_EV_PRICE_DISCOUNT = 'EV_PRICE_DISCOUNT';
  protected $amountType = Price::class;
  protected $amountDataType = '';
  
  public $percentage;
  
  public $type;

  
  public function setAmount(Price $amount)
  {
    $this->amount = $amount;
  }
  
  public function getAmount()
  {
    return $this->amount;
  }
  public function setPercentage($percentage)
  {
    $this->percentage = $percentage;
  }
  public function getPercentage()
  {
    return $this->percentage;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ProductSustainabilityIncentive::class, 'Google_Service_ShoppingContent_ProductSustainabilityIncentive');

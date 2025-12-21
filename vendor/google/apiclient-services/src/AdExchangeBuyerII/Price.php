<?php


namespace Google\Service\AdExchangeBuyerII;

class Price extends \Google\Model
{
  
  public const PRICING_TYPE_PRICING_TYPE_UNSPECIFIED = 'PRICING_TYPE_UNSPECIFIED';
  
  public const PRICING_TYPE_COST_PER_MILLE = 'COST_PER_MILLE';
  
  public const PRICING_TYPE_COST_PER_DAY = 'COST_PER_DAY';
  protected $amountType = Money::class;
  protected $amountDataType = '';
  
  public $pricingType;

  
  public function setAmount(Money $amount)
  {
    $this->amount = $amount;
  }
  
  public function getAmount()
  {
    return $this->amount;
  }
  
  public function setPricingType($pricingType)
  {
    $this->pricingType = $pricingType;
  }
  
  public function getPricingType()
  {
    return $this->pricingType;
  }
}


class_alias(Price::class, 'Google_Service_AdExchangeBuyerII_Price');

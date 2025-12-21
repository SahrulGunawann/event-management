<?php


namespace Google\Service\ShoppingContent;

class ProductSubscriptionCost extends \Google\Model
{
  protected $amountType = Price::class;
  protected $amountDataType = '';
  
  public $period;
  
  public $periodLength;

  
  public function setAmount(Price $amount)
  {
    $this->amount = $amount;
  }
  
  public function getAmount()
  {
    return $this->amount;
  }
  
  public function setPeriod($period)
  {
    $this->period = $period;
  }
  
  public function getPeriod()
  {
    return $this->period;
  }
  
  public function setPeriodLength($periodLength)
  {
    $this->periodLength = $periodLength;
  }
  
  public function getPeriodLength()
  {
    return $this->periodLength;
  }
}


class_alias(ProductSubscriptionCost::class, 'Google_Service_ShoppingContent_ProductSubscriptionCost');

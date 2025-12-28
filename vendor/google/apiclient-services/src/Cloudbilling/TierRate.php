<?php


namespace Google\Service\Cloudbilling;

class TierRate extends \Google\Model
{
  
  public $startUsageAmount;
  protected $unitPriceType = Money::class;
  protected $unitPriceDataType = '';

  public function setStartUsageAmount($startUsageAmount)
  {
    $this->startUsageAmount = $startUsageAmount;
  }
  public function getStartUsageAmount()
  {
    return $this->startUsageAmount;
  }
  
  public function setUnitPrice(Money $unitPrice)
  {
    $this->unitPrice = $unitPrice;
  }
  
  public function getUnitPrice()
  {
    return $this->unitPrice;
  }
}


class_alias(TierRate::class, 'Google_Service_Cloudbilling_TierRate');

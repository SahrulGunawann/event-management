<?php


namespace Google\Service\DisplayVideo;

class RateDetails extends \Google\Model
{
  
  public const INVENTORY_SOURCE_RATE_TYPE_INVENTORY_SOURCE_RATE_TYPE_UNSPECIFIED = 'INVENTORY_SOURCE_RATE_TYPE_UNSPECIFIED';
  
  public const INVENTORY_SOURCE_RATE_TYPE_INVENTORY_SOURCE_RATE_TYPE_CPM_FIXED = 'INVENTORY_SOURCE_RATE_TYPE_CPM_FIXED';
  
  public const INVENTORY_SOURCE_RATE_TYPE_INVENTORY_SOURCE_RATE_TYPE_CPM_FLOOR = 'INVENTORY_SOURCE_RATE_TYPE_CPM_FLOOR';
  
  public const INVENTORY_SOURCE_RATE_TYPE_INVENTORY_SOURCE_RATE_TYPE_CPD = 'INVENTORY_SOURCE_RATE_TYPE_CPD';
  
  public const INVENTORY_SOURCE_RATE_TYPE_INVENTORY_SOURCE_RATE_TYPE_FLAT = 'INVENTORY_SOURCE_RATE_TYPE_FLAT';
  
  public $inventorySourceRateType;
  protected $minimumSpendType = Money::class;
  protected $minimumSpendDataType = '';
  protected $rateType = Money::class;
  protected $rateDataType = '';
  
  public $unitsPurchased;

  
  public function setInventorySourceRateType($inventorySourceRateType)
  {
    $this->inventorySourceRateType = $inventorySourceRateType;
  }
  
  public function getInventorySourceRateType()
  {
    return $this->inventorySourceRateType;
  }
  
  public function setMinimumSpend(Money $minimumSpend)
  {
    $this->minimumSpend = $minimumSpend;
  }
  
  public function getMinimumSpend()
  {
    return $this->minimumSpend;
  }
  
  public function setRate(Money $rate)
  {
    $this->rate = $rate;
  }
  
  public function getRate()
  {
    return $this->rate;
  }
  
  public function setUnitsPurchased($unitsPurchased)
  {
    $this->unitsPurchased = $unitsPurchased;
  }
  
  public function getUnitsPurchased()
  {
    return $this->unitsPurchased;
  }
}


class_alias(RateDetails::class, 'Google_Service_DisplayVideo_RateDetails');

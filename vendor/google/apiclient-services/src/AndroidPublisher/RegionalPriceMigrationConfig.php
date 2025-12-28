<?php


namespace Google\Service\AndroidPublisher;

class RegionalPriceMigrationConfig extends \Google\Model
{
  
  public const PRICE_INCREASE_TYPE_PRICE_INCREASE_TYPE_UNSPECIFIED = 'PRICE_INCREASE_TYPE_UNSPECIFIED';
  
  public const PRICE_INCREASE_TYPE_PRICE_INCREASE_TYPE_OPT_IN = 'PRICE_INCREASE_TYPE_OPT_IN';
  
  public const PRICE_INCREASE_TYPE_PRICE_INCREASE_TYPE_OPT_OUT = 'PRICE_INCREASE_TYPE_OPT_OUT';
  
  public $oldestAllowedPriceVersionTime;
  
  public $priceIncreaseType;
  
  public $regionCode;

  
  public function setOldestAllowedPriceVersionTime($oldestAllowedPriceVersionTime)
  {
    $this->oldestAllowedPriceVersionTime = $oldestAllowedPriceVersionTime;
  }
  
  public function getOldestAllowedPriceVersionTime()
  {
    return $this->oldestAllowedPriceVersionTime;
  }
  
  public function setPriceIncreaseType($priceIncreaseType)
  {
    $this->priceIncreaseType = $priceIncreaseType;
  }
  
  public function getPriceIncreaseType()
  {
    return $this->priceIncreaseType;
  }
  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
}


class_alias(RegionalPriceMigrationConfig::class, 'Google_Service_AndroidPublisher_RegionalPriceMigrationConfig');

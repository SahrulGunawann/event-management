<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1PricePhase extends \Google\Collection
{
  
  public const PERIOD_TYPE_PERIOD_TYPE_UNSPECIFIED = 'PERIOD_TYPE_UNSPECIFIED';
  
  public const PERIOD_TYPE_DAY = 'DAY';
  
  public const PERIOD_TYPE_MONTH = 'MONTH';
  
  public const PERIOD_TYPE_YEAR = 'YEAR';
  protected $collection_key = 'priceTiers';
  
  public $firstPeriod;
  
  public $lastPeriod;
  
  public $periodType;
  protected $priceType = GoogleCloudChannelV1Price::class;
  protected $priceDataType = '';
  protected $priceTiersType = GoogleCloudChannelV1PriceTier::class;
  protected $priceTiersDataType = 'array';

  
  public function setFirstPeriod($firstPeriod)
  {
    $this->firstPeriod = $firstPeriod;
  }
  
  public function getFirstPeriod()
  {
    return $this->firstPeriod;
  }
  
  public function setLastPeriod($lastPeriod)
  {
    $this->lastPeriod = $lastPeriod;
  }
  
  public function getLastPeriod()
  {
    return $this->lastPeriod;
  }
  
  public function setPeriodType($periodType)
  {
    $this->periodType = $periodType;
  }
  
  public function getPeriodType()
  {
    return $this->periodType;
  }
  
  public function setPrice(GoogleCloudChannelV1Price $price)
  {
    $this->price = $price;
  }
  
  public function getPrice()
  {
    return $this->price;
  }
  
  public function setPriceTiers($priceTiers)
  {
    $this->priceTiers = $priceTiers;
  }
  
  public function getPriceTiers()
  {
    return $this->priceTiers;
  }
}


class_alias(GoogleCloudChannelV1PricePhase::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1PricePhase');

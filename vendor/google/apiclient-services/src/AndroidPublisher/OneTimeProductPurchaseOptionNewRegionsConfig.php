<?php


namespace Google\Service\AndroidPublisher;

class OneTimeProductPurchaseOptionNewRegionsConfig extends \Google\Model
{
  
  public const AVAILABILITY_AVAILABILITY_UNSPECIFIED = 'AVAILABILITY_UNSPECIFIED';
  
  public const AVAILABILITY_AVAILABLE = 'AVAILABLE';
  
  public const AVAILABILITY_NO_LONGER_AVAILABLE = 'NO_LONGER_AVAILABLE';
  
  public $availability;
  protected $eurPriceType = Money::class;
  protected $eurPriceDataType = '';
  protected $usdPriceType = Money::class;
  protected $usdPriceDataType = '';

  
  public function setAvailability($availability)
  {
    $this->availability = $availability;
  }
  
  public function getAvailability()
  {
    return $this->availability;
  }
  
  public function setEurPrice(Money $eurPrice)
  {
    $this->eurPrice = $eurPrice;
  }
  
  public function getEurPrice()
  {
    return $this->eurPrice;
  }
  
  public function setUsdPrice(Money $usdPrice)
  {
    $this->usdPrice = $usdPrice;
  }
  
  public function getUsdPrice()
  {
    return $this->usdPrice;
  }
}


class_alias(OneTimeProductPurchaseOptionNewRegionsConfig::class, 'Google_Service_AndroidPublisher_OneTimeProductPurchaseOptionNewRegionsConfig');

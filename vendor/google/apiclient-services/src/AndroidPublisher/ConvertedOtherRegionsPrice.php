<?php


namespace Google\Service\AndroidPublisher;

class ConvertedOtherRegionsPrice extends \Google\Model
{
  protected $eurPriceType = Money::class;
  protected $eurPriceDataType = '';
  protected $usdPriceType = Money::class;
  protected $usdPriceDataType = '';

  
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


class_alias(ConvertedOtherRegionsPrice::class, 'Google_Service_AndroidPublisher_ConvertedOtherRegionsPrice');

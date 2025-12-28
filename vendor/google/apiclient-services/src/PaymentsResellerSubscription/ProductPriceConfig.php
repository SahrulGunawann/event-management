<?php


namespace Google\Service\PaymentsResellerSubscription;

class ProductPriceConfig extends \Google\Model
{
  protected $amountType = Amount::class;
  protected $amountDataType = '';
  
  public $regionCode;

  
  public function setAmount(Amount $amount)
  {
    $this->amount = $amount;
  }
  
  public function getAmount()
  {
    return $this->amount;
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


class_alias(ProductPriceConfig::class, 'Google_Service_PaymentsResellerSubscription_ProductPriceConfig');

<?php


namespace Google\Service\ManufacturerCenter;

class Price extends \Google\Model
{
  
  public $amount;
  
  public $currency;

  
  public function setAmount($amount)
  {
    $this->amount = $amount;
  }
  
  public function getAmount()
  {
    return $this->amount;
  }
  
  public function setCurrency($currency)
  {
    $this->currency = $currency;
  }
  
  public function getCurrency()
  {
    return $this->currency;
  }
}


class_alias(Price::class, 'Google_Service_ManufacturerCenter_Price');

<?php


namespace Google\Service\Merchant;

class Price extends \Google\Model
{
  
  public $amountMicros;
  
  public $currencyCode;

  
  public function setAmountMicros($amountMicros)
  {
    $this->amountMicros = $amountMicros;
  }
  
  public function getAmountMicros()
  {
    return $this->amountMicros;
  }
  
  public function setCurrencyCode($currencyCode)
  {
    $this->currencyCode = $currencyCode;
  }
  
  public function getCurrencyCode()
  {
    return $this->currencyCode;
  }
}


class_alias(Price::class, 'Google_Service_Merchant_Price');

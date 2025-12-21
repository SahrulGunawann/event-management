<?php


namespace Google\Service\PaymentsResellerSubscription;

class Amount extends \Google\Model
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


class_alias(Amount::class, 'Google_Service_PaymentsResellerSubscription_Amount');

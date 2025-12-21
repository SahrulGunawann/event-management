<?php


namespace Google\Service\CloudBillingBudget;

class GoogleTypeMoney extends \Google\Model
{
  
  public $currencyCode;
  
  public $nanos;
  
  public $units;

  
  public function setCurrencyCode($currencyCode)
  {
    $this->currencyCode = $currencyCode;
  }
  
  public function getCurrencyCode()
  {
    return $this->currencyCode;
  }
  
  public function setNanos($nanos)
  {
    $this->nanos = $nanos;
  }
  
  public function getNanos()
  {
    return $this->nanos;
  }
  
  public function setUnits($units)
  {
    $this->units = $units;
  }
  
  public function getUnits()
  {
    return $this->units;
  }
}


class_alias(GoogleTypeMoney::class, 'Google_Service_CloudBillingBudget_GoogleTypeMoney');

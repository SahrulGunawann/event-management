<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaTransactionInfo extends \Google\Model
{
  
  public $cost;
  
  public $currency;
  
  public $discountValue;
  
  public $tax;
  
  public $transactionId;
  
  public $value;

  
  public function setCost($cost)
  {
    $this->cost = $cost;
  }
  
  public function getCost()
  {
    return $this->cost;
  }
  
  public function setCurrency($currency)
  {
    $this->currency = $currency;
  }
  
  public function getCurrency()
  {
    return $this->currency;
  }
  
  public function setDiscountValue($discountValue)
  {
    $this->discountValue = $discountValue;
  }
  
  public function getDiscountValue()
  {
    return $this->discountValue;
  }
  
  public function setTax($tax)
  {
    $this->tax = $tax;
  }
  
  public function getTax()
  {
    return $this->tax;
  }
  
  public function setTransactionId($transactionId)
  {
    $this->transactionId = $transactionId;
  }
  
  public function getTransactionId()
  {
    return $this->transactionId;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaTransactionInfo::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaTransactionInfo');

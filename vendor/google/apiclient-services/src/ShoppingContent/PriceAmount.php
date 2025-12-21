<?php


namespace Google\Service\ShoppingContent;

class PriceAmount extends \Google\Model
{
  
  public $currency;
  
  public $value;

  
  public function setCurrency($currency)
  {
    $this->currency = $currency;
  }
  
  public function getCurrency()
  {
    return $this->currency;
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


class_alias(PriceAmount::class, 'Google_Service_ShoppingContent_PriceAmount');

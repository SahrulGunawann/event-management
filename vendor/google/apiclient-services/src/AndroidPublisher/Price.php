<?php


namespace Google\Service\AndroidPublisher;

class Price extends \Google\Model
{
  
  public $currency;
  
  public $priceMicros;

  
  public function setCurrency($currency)
  {
    $this->currency = $currency;
  }
  
  public function getCurrency()
  {
    return $this->currency;
  }
  
  public function setPriceMicros($priceMicros)
  {
    $this->priceMicros = $priceMicros;
  }
  
  public function getPriceMicros()
  {
    return $this->priceMicros;
  }
}


class_alias(Price::class, 'Google_Service_AndroidPublisher_Price');

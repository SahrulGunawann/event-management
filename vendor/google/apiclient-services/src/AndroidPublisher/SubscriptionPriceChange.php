<?php


namespace Google\Service\AndroidPublisher;

class SubscriptionPriceChange extends \Google\Model
{
  protected $newPriceType = Price::class;
  protected $newPriceDataType = '';
  
  public $state;

  
  public function setNewPrice(Price $newPrice)
  {
    $this->newPrice = $newPrice;
  }
  
  public function getNewPrice()
  {
    return $this->newPrice;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(SubscriptionPriceChange::class, 'Google_Service_AndroidPublisher_SubscriptionPriceChange');

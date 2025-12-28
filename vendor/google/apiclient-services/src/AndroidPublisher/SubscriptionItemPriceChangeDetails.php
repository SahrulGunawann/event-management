<?php


namespace Google\Service\AndroidPublisher;

class SubscriptionItemPriceChangeDetails extends \Google\Model
{
  
  public const PRICE_CHANGE_MODE_PRICE_CHANGE_MODE_UNSPECIFIED = 'PRICE_CHANGE_MODE_UNSPECIFIED';
  
  public const PRICE_CHANGE_MODE_PRICE_DECREASE = 'PRICE_DECREASE';
  
  public const PRICE_CHANGE_MODE_PRICE_INCREASE = 'PRICE_INCREASE';
  
  public const PRICE_CHANGE_MODE_OPT_OUT_PRICE_INCREASE = 'OPT_OUT_PRICE_INCREASE';
  
  public const PRICE_CHANGE_STATE_PRICE_CHANGE_STATE_UNSPECIFIED = 'PRICE_CHANGE_STATE_UNSPECIFIED';
  
  public const PRICE_CHANGE_STATE_OUTSTANDING = 'OUTSTANDING';
  
  public const PRICE_CHANGE_STATE_CONFIRMED = 'CONFIRMED';
  
  public const PRICE_CHANGE_STATE_APPLIED = 'APPLIED';
  
  public const PRICE_CHANGE_STATE_CANCELED = 'CANCELED';
  
  public $expectedNewPriceChargeTime;
  protected $newPriceType = Money::class;
  protected $newPriceDataType = '';
  
  public $priceChangeMode;
  
  public $priceChangeState;

  
  public function setExpectedNewPriceChargeTime($expectedNewPriceChargeTime)
  {
    $this->expectedNewPriceChargeTime = $expectedNewPriceChargeTime;
  }
  
  public function getExpectedNewPriceChargeTime()
  {
    return $this->expectedNewPriceChargeTime;
  }
  
  public function setNewPrice(Money $newPrice)
  {
    $this->newPrice = $newPrice;
  }
  
  public function getNewPrice()
  {
    return $this->newPrice;
  }
  
  public function setPriceChangeMode($priceChangeMode)
  {
    $this->priceChangeMode = $priceChangeMode;
  }
  
  public function getPriceChangeMode()
  {
    return $this->priceChangeMode;
  }
  
  public function setPriceChangeState($priceChangeState)
  {
    $this->priceChangeState = $priceChangeState;
  }
  
  public function getPriceChangeState()
  {
    return $this->priceChangeState;
  }
}


class_alias(SubscriptionItemPriceChangeDetails::class, 'Google_Service_AndroidPublisher_SubscriptionItemPriceChangeDetails');

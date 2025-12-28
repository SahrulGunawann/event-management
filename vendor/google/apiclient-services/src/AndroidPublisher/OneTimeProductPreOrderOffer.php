<?php


namespace Google\Service\AndroidPublisher;

class OneTimeProductPreOrderOffer extends \Google\Model
{
  
  public const PRICE_CHANGE_BEHAVIOR_PRE_ORDER_PRICE_CHANGE_BEHAVIOR_UNSPECIFIED = 'PRE_ORDER_PRICE_CHANGE_BEHAVIOR_UNSPECIFIED';
  
  public const PRICE_CHANGE_BEHAVIOR_PRE_ORDER_PRICE_CHANGE_BEHAVIOR_TWO_POINT_LOWEST = 'PRE_ORDER_PRICE_CHANGE_BEHAVIOR_TWO_POINT_LOWEST';
  
  public const PRICE_CHANGE_BEHAVIOR_PRE_ORDER_PRICE_CHANGE_BEHAVIOR_NEW_ORDERS_ONLY = 'PRE_ORDER_PRICE_CHANGE_BEHAVIOR_NEW_ORDERS_ONLY';
  
  public $endTime;
  
  public $priceChangeBehavior;
  
  public $releaseTime;
  
  public $startTime;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setPriceChangeBehavior($priceChangeBehavior)
  {
    $this->priceChangeBehavior = $priceChangeBehavior;
  }
  
  public function getPriceChangeBehavior()
  {
    return $this->priceChangeBehavior;
  }
  
  public function setReleaseTime($releaseTime)
  {
    $this->releaseTime = $releaseTime;
  }
  
  public function getReleaseTime()
  {
    return $this->releaseTime;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(OneTimeProductPreOrderOffer::class, 'Google_Service_AndroidPublisher_OneTimeProductPreOrderOffer');

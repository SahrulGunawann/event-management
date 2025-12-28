<?php


namespace Google\Service\AndroidPublisher;

class OneTimeProductDiscountedOffer extends \Google\Model
{
  
  public $endTime;
  
  public $redemptionLimit;
  
  public $startTime;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setRedemptionLimit($redemptionLimit)
  {
    $this->redemptionLimit = $redemptionLimit;
  }
  
  public function getRedemptionLimit()
  {
    return $this->redemptionLimit;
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


class_alias(OneTimeProductDiscountedOffer::class, 'Google_Service_AndroidPublisher_OneTimeProductDiscountedOffer');

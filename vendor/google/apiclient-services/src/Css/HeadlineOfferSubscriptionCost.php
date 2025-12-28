<?php


namespace Google\Service\Css;

class HeadlineOfferSubscriptionCost extends \Google\Model
{
  
  public const PERIOD_SUBSCRIPTION_PERIOD_UNSPECIFIED = 'SUBSCRIPTION_PERIOD_UNSPECIFIED';
  
  public const PERIOD_MONTH = 'MONTH';
  
  public const PERIOD_YEAR = 'YEAR';
  protected $amountType = Price::class;
  protected $amountDataType = '';
  
  public $period;
  
  public $periodLength;

  
  public function setAmount(Price $amount)
  {
    $this->amount = $amount;
  }
  
  public function getAmount()
  {
    return $this->amount;
  }
  
  public function setPeriod($period)
  {
    $this->period = $period;
  }
  
  public function getPeriod()
  {
    return $this->period;
  }
  
  public function setPeriodLength($periodLength)
  {
    $this->periodLength = $periodLength;
  }
  
  public function getPeriodLength()
  {
    return $this->periodLength;
  }
}


class_alias(HeadlineOfferSubscriptionCost::class, 'Google_Service_Css_HeadlineOfferSubscriptionCost');

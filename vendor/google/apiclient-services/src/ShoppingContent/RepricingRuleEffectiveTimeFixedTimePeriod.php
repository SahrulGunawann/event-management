<?php


namespace Google\Service\ShoppingContent;

class RepricingRuleEffectiveTimeFixedTimePeriod extends \Google\Model
{
  
  public $endTime;
  
  public $startTime;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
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


class_alias(RepricingRuleEffectiveTimeFixedTimePeriod::class, 'Google_Service_ShoppingContent_RepricingRuleEffectiveTimeFixedTimePeriod');

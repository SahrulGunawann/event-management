<?php


namespace Google\Service\ShoppingContent;

class RepricingRuleEffectiveTime extends \Google\Collection
{
  protected $collection_key = 'fixedTimePeriods';
  
  public $fixedTimePeriods;
  protected $fixedTimePeriodsType = RepricingRuleEffectiveTimeFixedTimePeriod::class;
  protected $fixedTimePeriodsDataType = 'array';

  
  public function setFixedTimePeriods($fixedTimePeriods)
  {
    $this->fixedTimePeriods = $fixedTimePeriods;
  }
  
  public function getFixedTimePeriods()
  {
    return $this->fixedTimePeriods;
  }
}


class_alias(RepricingRuleEffectiveTime::class, 'Google_Service_ShoppingContent_RepricingRuleEffectiveTime');

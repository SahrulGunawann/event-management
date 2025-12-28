<?php


namespace Google\Service\Dfareporting;

class PricingSchedule extends \Google\Collection
{
  public const CAP_COST_OPTION_CAP_COST_NONE = 'CAP_COST_NONE';
  public const CAP_COST_OPTION_CAP_COST_MONTHLY = 'CAP_COST_MONTHLY';
  public const CAP_COST_OPTION_CAP_COST_CUMULATIVE = 'CAP_COST_CUMULATIVE';
  public const PRICING_TYPE_PRICING_TYPE_CPM = 'PRICING_TYPE_CPM';
  public const PRICING_TYPE_PRICING_TYPE_CPC = 'PRICING_TYPE_CPC';
  public const PRICING_TYPE_PRICING_TYPE_CPA = 'PRICING_TYPE_CPA';
  public const PRICING_TYPE_PRICING_TYPE_FLAT_RATE_IMPRESSIONS = 'PRICING_TYPE_FLAT_RATE_IMPRESSIONS';
  public const PRICING_TYPE_PRICING_TYPE_FLAT_RATE_CLICKS = 'PRICING_TYPE_FLAT_RATE_CLICKS';
  public const PRICING_TYPE_PRICING_TYPE_CPM_ACTIVEVIEW = 'PRICING_TYPE_CPM_ACTIVEVIEW';
  protected $collection_key = 'pricingPeriods';
  
  public $capCostOption;
  
  public $endDate;
  
  public $flighted;
  
  public $floodlightActivityId;
  protected $pricingPeriodsType = PricingSchedulePricingPeriod::class;
  protected $pricingPeriodsDataType = 'array';
  
  public $pricingType;
  
  public $startDate;
  
  public $testingStartDate;

  
  public function setCapCostOption($capCostOption)
  {
    $this->capCostOption = $capCostOption;
  }
  
  public function getCapCostOption()
  {
    return $this->capCostOption;
  }
  
  public function setEndDate($endDate)
  {
    $this->endDate = $endDate;
  }
  
  public function getEndDate()
  {
    return $this->endDate;
  }
  
  public function setFlighted($flighted)
  {
    $this->flighted = $flighted;
  }
  
  public function getFlighted()
  {
    return $this->flighted;
  }
  
  public function setFloodlightActivityId($floodlightActivityId)
  {
    $this->floodlightActivityId = $floodlightActivityId;
  }
  
  public function getFloodlightActivityId()
  {
    return $this->floodlightActivityId;
  }
  
  public function setPricingPeriods($pricingPeriods)
  {
    $this->pricingPeriods = $pricingPeriods;
  }
  
  public function getPricingPeriods()
  {
    return $this->pricingPeriods;
  }
  
  public function setPricingType($pricingType)
  {
    $this->pricingType = $pricingType;
  }
  
  public function getPricingType()
  {
    return $this->pricingType;
  }
  
  public function setStartDate($startDate)
  {
    $this->startDate = $startDate;
  }
  
  public function getStartDate()
  {
    return $this->startDate;
  }
  
  public function setTestingStartDate($testingStartDate)
  {
    $this->testingStartDate = $testingStartDate;
  }
  
  public function getTestingStartDate()
  {
    return $this->testingStartDate;
  }
}


class_alias(PricingSchedule::class, 'Google_Service_Dfareporting_PricingSchedule');

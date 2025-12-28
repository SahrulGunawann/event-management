<?php


namespace Google\Service\Cloudbilling;

class PricingInfo extends \Google\Model
{
  protected $aggregationInfoType = AggregationInfo::class;
  protected $aggregationInfoDataType = '';
  
  public $currencyConversionRate;
  
  public $effectiveTime;
  protected $pricingExpressionType = PricingExpression::class;
  protected $pricingExpressionDataType = '';
  
  public $summary;

  
  public function setAggregationInfo(AggregationInfo $aggregationInfo)
  {
    $this->aggregationInfo = $aggregationInfo;
  }
  
  public function getAggregationInfo()
  {
    return $this->aggregationInfo;
  }
  public function setCurrencyConversionRate($currencyConversionRate)
  {
    $this->currencyConversionRate = $currencyConversionRate;
  }
  public function getCurrencyConversionRate()
  {
    return $this->currencyConversionRate;
  }
  
  public function setEffectiveTime($effectiveTime)
  {
    $this->effectiveTime = $effectiveTime;
  }
  
  public function getEffectiveTime()
  {
    return $this->effectiveTime;
  }
  
  public function setPricingExpression(PricingExpression $pricingExpression)
  {
    $this->pricingExpression = $pricingExpression;
  }
  
  public function getPricingExpression()
  {
    return $this->pricingExpression;
  }
  
  public function setSummary($summary)
  {
    $this->summary = $summary;
  }
  
  public function getSummary()
  {
    return $this->summary;
  }
}


class_alias(PricingInfo::class, 'Google_Service_Cloudbilling_PricingInfo');

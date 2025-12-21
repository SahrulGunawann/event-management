<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataQualityRuleStatisticRangeExpectation extends \Google\Model
{
  
  public const STATISTIC_STATISTIC_UNDEFINED = 'STATISTIC_UNDEFINED';
  
  public const STATISTIC_MEAN = 'MEAN';
  
  public const STATISTIC_MIN = 'MIN';
  
  public const STATISTIC_MAX = 'MAX';
  
  public $maxValue;
  
  public $minValue;
  
  public $statistic;
  
  public $strictMaxEnabled;
  
  public $strictMinEnabled;

  
  public function setMaxValue($maxValue)
  {
    $this->maxValue = $maxValue;
  }
  
  public function getMaxValue()
  {
    return $this->maxValue;
  }
  
  public function setMinValue($minValue)
  {
    $this->minValue = $minValue;
  }
  
  public function getMinValue()
  {
    return $this->minValue;
  }
  
  public function setStatistic($statistic)
  {
    $this->statistic = $statistic;
  }
  
  public function getStatistic()
  {
    return $this->statistic;
  }
  
  public function setStrictMaxEnabled($strictMaxEnabled)
  {
    $this->strictMaxEnabled = $strictMaxEnabled;
  }
  
  public function getStrictMaxEnabled()
  {
    return $this->strictMaxEnabled;
  }
  
  public function setStrictMinEnabled($strictMinEnabled)
  {
    $this->strictMinEnabled = $strictMinEnabled;
  }
  
  public function getStrictMinEnabled()
  {
    return $this->strictMinEnabled;
  }
}


class_alias(GoogleCloudDataplexV1DataQualityRuleStatisticRangeExpectation::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataQualityRuleStatisticRangeExpectation');

<?php


namespace Google\Service\Monitoring;

class MetricThreshold extends \Google\Collection
{
  
  public const COMPARISON_COMPARISON_UNSPECIFIED = 'COMPARISON_UNSPECIFIED';
  
  public const COMPARISON_COMPARISON_GT = 'COMPARISON_GT';
  
  public const COMPARISON_COMPARISON_GE = 'COMPARISON_GE';
  
  public const COMPARISON_COMPARISON_LT = 'COMPARISON_LT';
  
  public const COMPARISON_COMPARISON_LE = 'COMPARISON_LE';
  
  public const COMPARISON_COMPARISON_EQ = 'COMPARISON_EQ';
  
  public const COMPARISON_COMPARISON_NE = 'COMPARISON_NE';
  
  public const EVALUATION_MISSING_DATA_EVALUATION_MISSING_DATA_UNSPECIFIED = 'EVALUATION_MISSING_DATA_UNSPECIFIED';
  
  public const EVALUATION_MISSING_DATA_EVALUATION_MISSING_DATA_INACTIVE = 'EVALUATION_MISSING_DATA_INACTIVE';
  
  public const EVALUATION_MISSING_DATA_EVALUATION_MISSING_DATA_ACTIVE = 'EVALUATION_MISSING_DATA_ACTIVE';
  
  public const EVALUATION_MISSING_DATA_EVALUATION_MISSING_DATA_NO_OP = 'EVALUATION_MISSING_DATA_NO_OP';
  protected $collection_key = 'denominatorAggregations';
  protected $aggregationsType = Aggregation::class;
  protected $aggregationsDataType = 'array';
  
  public $comparison;
  protected $denominatorAggregationsType = Aggregation::class;
  protected $denominatorAggregationsDataType = 'array';
  
  public $denominatorFilter;
  
  public $duration;
  
  public $evaluationMissingData;
  
  public $filter;
  protected $forecastOptionsType = ForecastOptions::class;
  protected $forecastOptionsDataType = '';
  
  public $thresholdValue;
  protected $triggerType = Trigger::class;
  protected $triggerDataType = '';

  
  public function setAggregations($aggregations)
  {
    $this->aggregations = $aggregations;
  }
  
  public function getAggregations()
  {
    return $this->aggregations;
  }
  
  public function setComparison($comparison)
  {
    $this->comparison = $comparison;
  }
  
  public function getComparison()
  {
    return $this->comparison;
  }
  
  public function setDenominatorAggregations($denominatorAggregations)
  {
    $this->denominatorAggregations = $denominatorAggregations;
  }
  
  public function getDenominatorAggregations()
  {
    return $this->denominatorAggregations;
  }
  
  public function setDenominatorFilter($denominatorFilter)
  {
    $this->denominatorFilter = $denominatorFilter;
  }
  
  public function getDenominatorFilter()
  {
    return $this->denominatorFilter;
  }
  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setEvaluationMissingData($evaluationMissingData)
  {
    $this->evaluationMissingData = $evaluationMissingData;
  }
  
  public function getEvaluationMissingData()
  {
    return $this->evaluationMissingData;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setForecastOptions(ForecastOptions $forecastOptions)
  {
    $this->forecastOptions = $forecastOptions;
  }
  
  public function getForecastOptions()
  {
    return $this->forecastOptions;
  }
  public function setThresholdValue($thresholdValue)
  {
    $this->thresholdValue = $thresholdValue;
  }
  public function getThresholdValue()
  {
    return $this->thresholdValue;
  }
  
  public function setTrigger(Trigger $trigger)
  {
    $this->trigger = $trigger;
  }
  
  public function getTrigger()
  {
    return $this->trigger;
  }
}


class_alias(MetricThreshold::class, 'Google_Service_Monitoring_MetricThreshold');

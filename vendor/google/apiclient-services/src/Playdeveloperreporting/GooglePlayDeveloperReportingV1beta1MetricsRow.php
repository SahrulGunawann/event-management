<?php


namespace Google\Service\Playdeveloperreporting;

class GooglePlayDeveloperReportingV1beta1MetricsRow extends \Google\Collection
{
  
  public const AGGREGATION_PERIOD_AGGREGATION_PERIOD_UNSPECIFIED = 'AGGREGATION_PERIOD_UNSPECIFIED';
  
  public const AGGREGATION_PERIOD_HOURLY = 'HOURLY';
  
  public const AGGREGATION_PERIOD_DAILY = 'DAILY';
  
  public const AGGREGATION_PERIOD_FULL_RANGE = 'FULL_RANGE';
  protected $collection_key = 'metrics';
  
  public $aggregationPeriod;
  protected $dimensionsType = GooglePlayDeveloperReportingV1beta1DimensionValue::class;
  protected $dimensionsDataType = 'array';
  protected $metricsType = GooglePlayDeveloperReportingV1beta1MetricValue::class;
  protected $metricsDataType = 'array';
  protected $startTimeType = GoogleTypeDateTime::class;
  protected $startTimeDataType = '';

  
  public function setAggregationPeriod($aggregationPeriod)
  {
    $this->aggregationPeriod = $aggregationPeriod;
  }
  
  public function getAggregationPeriod()
  {
    return $this->aggregationPeriod;
  }
  
  public function setDimensions($dimensions)
  {
    $this->dimensions = $dimensions;
  }
  
  public function getDimensions()
  {
    return $this->dimensions;
  }
  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setStartTime(GoogleTypeDateTime $startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(GooglePlayDeveloperReportingV1beta1MetricsRow::class, 'Google_Service_Playdeveloperreporting_GooglePlayDeveloperReportingV1beta1MetricsRow');

<?php


namespace Google\Service\MyBusinessBusinessCalls;

class BusinessCallsInsights extends \Google\Model
{
  protected $aggregateMetricsType = AggregateMetrics::class;
  protected $aggregateMetricsDataType = '';
  
  public $metricType;
  
  public $name;

  
  public function setAggregateMetrics(AggregateMetrics $aggregateMetrics)
  {
    $this->aggregateMetrics = $aggregateMetrics;
  }
  
  public function getAggregateMetrics()
  {
    return $this->aggregateMetrics;
  }
  
  public function setMetricType($metricType)
  {
    $this->metricType = $metricType;
  }
  
  public function getMetricType()
  {
    return $this->metricType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(BusinessCallsInsights::class, 'Google_Service_MyBusinessBusinessCalls_BusinessCallsInsights');

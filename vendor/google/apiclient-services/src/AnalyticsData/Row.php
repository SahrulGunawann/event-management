<?php


namespace Google\Service\AnalyticsData;

class Row extends \Google\Collection
{
  protected $collection_key = 'metricValues';
  protected $dimensionValuesType = DimensionValue::class;
  protected $dimensionValuesDataType = 'array';
  protected $metricValuesType = MetricValue::class;
  protected $metricValuesDataType = 'array';

  
  public function setDimensionValues($dimensionValues)
  {
    $this->dimensionValues = $dimensionValues;
  }
  
  public function getDimensionValues()
  {
    return $this->dimensionValues;
  }
  
  public function setMetricValues($metricValues)
  {
    $this->metricValues = $metricValues;
  }
  
  public function getMetricValues()
  {
    return $this->metricValues;
  }
}


class_alias(Row::class, 'Google_Service_AnalyticsData_Row');

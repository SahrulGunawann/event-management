<?php


namespace Google\Service\AnalyticsReporting;

class PivotHeaderEntry extends \Google\Collection
{
  protected $collection_key = 'dimensionValues';
  
  public $dimensionNames;
  
  public $dimensionValues;
  protected $metricType = MetricHeaderEntry::class;
  protected $metricDataType = '';

  
  public function setDimensionNames($dimensionNames)
  {
    $this->dimensionNames = $dimensionNames;
  }
  
  public function getDimensionNames()
  {
    return $this->dimensionNames;
  }
  
  public function setDimensionValues($dimensionValues)
  {
    $this->dimensionValues = $dimensionValues;
  }
  
  public function getDimensionValues()
  {
    return $this->dimensionValues;
  }
  
  public function setMetric(MetricHeaderEntry $metric)
  {
    $this->metric = $metric;
  }
  
  public function getMetric()
  {
    return $this->metric;
  }
}


class_alias(PivotHeaderEntry::class, 'Google_Service_AnalyticsReporting_PivotHeaderEntry');

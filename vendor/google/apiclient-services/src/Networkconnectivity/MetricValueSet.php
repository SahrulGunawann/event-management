<?php


namespace Google\Service\Networkconnectivity;

class MetricValueSet extends \Google\Collection
{
  protected $collection_key = 'metricValues';
  public $metricName;
  protected $metricValuesType = MetricValue::class;
  protected $metricValuesDataType = 'array';

  public function setMetricName($metricName)
  {
    $this->metricName = $metricName;
  }
  public function getMetricName()
  {
    return $this->metricName;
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


class_alias(MetricValueSet::class, 'Google_Service_Networkconnectivity_MetricValueSet');

<?php


namespace Google\Service\AnalyticsData;

class ActiveMetricRestriction extends \Google\Collection
{
  protected $collection_key = 'restrictedMetricTypes';
  
  public $metricName;
  
  public $restrictedMetricTypes;

  
  public function setMetricName($metricName)
  {
    $this->metricName = $metricName;
  }
  
  public function getMetricName()
  {
    return $this->metricName;
  }
  
  public function setRestrictedMetricTypes($restrictedMetricTypes)
  {
    $this->restrictedMetricTypes = $restrictedMetricTypes;
  }
  
  public function getRestrictedMetricTypes()
  {
    return $this->restrictedMetricTypes;
  }
}


class_alias(ActiveMetricRestriction::class, 'Google_Service_AnalyticsData_ActiveMetricRestriction');

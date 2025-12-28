<?php


namespace Google\Service\AnalyticsData;

class MetricOrderBy extends \Google\Model
{
  
  public $metricName;

  
  public function setMetricName($metricName)
  {
    $this->metricName = $metricName;
  }
  
  public function getMetricName()
  {
    return $this->metricName;
  }
}


class_alias(MetricOrderBy::class, 'Google_Service_AnalyticsData_MetricOrderBy');

<?php


namespace Google\Service\AnalyticsReporting;

class ReportRow extends \Google\Collection
{
  protected $collection_key = 'metrics';
  
  public $dimensions;
  protected $metricsType = DateRangeValues::class;
  protected $metricsDataType = 'array';

  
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
}


class_alias(ReportRow::class, 'Google_Service_AnalyticsReporting_ReportRow');

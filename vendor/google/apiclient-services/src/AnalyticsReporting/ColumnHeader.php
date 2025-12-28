<?php


namespace Google\Service\AnalyticsReporting;

class ColumnHeader extends \Google\Collection
{
  protected $collection_key = 'dimensions';
  
  public $dimensions;
  protected $metricHeaderType = MetricHeader::class;
  protected $metricHeaderDataType = '';

  
  public function setDimensions($dimensions)
  {
    $this->dimensions = $dimensions;
  }
  
  public function getDimensions()
  {
    return $this->dimensions;
  }
  
  public function setMetricHeader(MetricHeader $metricHeader)
  {
    $this->metricHeader = $metricHeader;
  }
  
  public function getMetricHeader()
  {
    return $this->metricHeader;
  }
}


class_alias(ColumnHeader::class, 'Google_Service_AnalyticsReporting_ColumnHeader');

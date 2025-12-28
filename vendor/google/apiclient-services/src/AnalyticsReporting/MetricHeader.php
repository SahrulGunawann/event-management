<?php


namespace Google\Service\AnalyticsReporting;

class MetricHeader extends \Google\Collection
{
  protected $collection_key = 'pivotHeaders';
  protected $metricHeaderEntriesType = MetricHeaderEntry::class;
  protected $metricHeaderEntriesDataType = 'array';
  protected $pivotHeadersType = PivotHeader::class;
  protected $pivotHeadersDataType = 'array';

  
  public function setMetricHeaderEntries($metricHeaderEntries)
  {
    $this->metricHeaderEntries = $metricHeaderEntries;
  }
  
  public function getMetricHeaderEntries()
  {
    return $this->metricHeaderEntries;
  }
  
  public function setPivotHeaders($pivotHeaders)
  {
    $this->pivotHeaders = $pivotHeaders;
  }
  
  public function getPivotHeaders()
  {
    return $this->pivotHeaders;
  }
}


class_alias(MetricHeader::class, 'Google_Service_AnalyticsReporting_MetricHeader');

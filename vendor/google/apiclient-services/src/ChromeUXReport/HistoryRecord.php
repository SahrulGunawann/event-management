<?php


namespace Google\Service\ChromeUXReport;

class HistoryRecord extends \Google\Collection
{
  protected $collection_key = 'collectionPeriods';
  protected $collectionPeriodsType = CollectionPeriod::class;
  protected $collectionPeriodsDataType = 'array';
  protected $keyType = HistoryKey::class;
  protected $keyDataType = '';
  protected $metricsType = MetricTimeseries::class;
  protected $metricsDataType = 'map';

  
  public function setCollectionPeriods($collectionPeriods)
  {
    $this->collectionPeriods = $collectionPeriods;
  }
  
  public function getCollectionPeriods()
  {
    return $this->collectionPeriods;
  }
  
  public function setKey(HistoryKey $key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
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


class_alias(HistoryRecord::class, 'Google_Service_ChromeUXReport_HistoryRecord');

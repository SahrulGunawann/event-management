<?php


namespace Google\Service\ChromeUXReport;

class Record extends \Google\Model
{
  protected $collectionPeriodType = CollectionPeriod::class;
  protected $collectionPeriodDataType = '';
  protected $keyType = Key::class;
  protected $keyDataType = '';
  protected $metricsType = Metric::class;
  protected $metricsDataType = 'map';

  
  public function setCollectionPeriod(CollectionPeriod $collectionPeriod)
  {
    $this->collectionPeriod = $collectionPeriod;
  }
  
  public function getCollectionPeriod()
  {
    return $this->collectionPeriod;
  }
  
  public function setKey(Key $key)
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


class_alias(Record::class, 'Google_Service_ChromeUXReport_Record');

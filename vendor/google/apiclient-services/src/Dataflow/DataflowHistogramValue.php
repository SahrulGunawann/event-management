<?php


namespace Google\Service\Dataflow;

class DataflowHistogramValue extends \Google\Collection
{
  protected $collection_key = 'bucketCounts';
  
  public $bucketCounts;
  protected $bucketOptionsType = BucketOptions::class;
  protected $bucketOptionsDataType = '';
  
  public $count;
  protected $outlierStatsType = OutlierStats::class;
  protected $outlierStatsDataType = '';

  
  public function setBucketCounts($bucketCounts)
  {
    $this->bucketCounts = $bucketCounts;
  }
  
  public function getBucketCounts()
  {
    return $this->bucketCounts;
  }
  
  public function setBucketOptions(BucketOptions $bucketOptions)
  {
    $this->bucketOptions = $bucketOptions;
  }
  
  public function getBucketOptions()
  {
    return $this->bucketOptions;
  }
  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setOutlierStats(OutlierStats $outlierStats)
  {
    $this->outlierStats = $outlierStats;
  }
  
  public function getOutlierStats()
  {
    return $this->outlierStats;
  }
}


class_alias(DataflowHistogramValue::class, 'Google_Service_Dataflow_DataflowHistogramValue');

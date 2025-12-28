<?php


namespace Google\Service\DiscoveryEngine;

class GoogleApiDistribution extends \Google\Collection
{
  protected $collection_key = 'exemplars';
  
  public $bucketCounts;
  protected $bucketOptionsType = GoogleApiDistributionBucketOptions::class;
  protected $bucketOptionsDataType = '';
  
  public $count;
  protected $exemplarsType = GoogleApiDistributionExemplar::class;
  protected $exemplarsDataType = 'array';
  
  public $mean;
  protected $rangeType = GoogleApiDistributionRange::class;
  protected $rangeDataType = '';
  
  public $sumOfSquaredDeviation;

  
  public function setBucketCounts($bucketCounts)
  {
    $this->bucketCounts = $bucketCounts;
  }
  
  public function getBucketCounts()
  {
    return $this->bucketCounts;
  }
  
  public function setBucketOptions(GoogleApiDistributionBucketOptions $bucketOptions)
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
  
  public function setExemplars($exemplars)
  {
    $this->exemplars = $exemplars;
  }
  
  public function getExemplars()
  {
    return $this->exemplars;
  }
  public function setMean($mean)
  {
    $this->mean = $mean;
  }
  public function getMean()
  {
    return $this->mean;
  }
  
  public function setRange(GoogleApiDistributionRange $range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
  public function setSumOfSquaredDeviation($sumOfSquaredDeviation)
  {
    $this->sumOfSquaredDeviation = $sumOfSquaredDeviation;
  }
  public function getSumOfSquaredDeviation()
  {
    return $this->sumOfSquaredDeviation;
  }
}


class_alias(GoogleApiDistribution::class, 'Google_Service_DiscoveryEngine_GoogleApiDistribution');

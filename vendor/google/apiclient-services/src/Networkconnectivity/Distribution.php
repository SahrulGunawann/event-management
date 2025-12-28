<?php


namespace Google\Service\Networkconnectivity;

class Distribution extends \Google\Collection
{
  protected $collection_key = 'exemplars';
  public $bucketCounts;
  public $count;
  protected $exemplarsType = Exemplar::class;
  protected $exemplarsDataType = 'array';
  protected $explicitBucketsType = ExplicitBuckets::class;
  protected $explicitBucketsDataType = '';
  protected $exponentialBucketsType = ExponentialBuckets::class;
  protected $exponentialBucketsDataType = '';
  protected $linearBucketsType = LinearBuckets::class;
  protected $linearBucketsDataType = '';
  public $maximum;
  public $mean;
  public $minimum;
  public $sumOfSquaredDeviation;

  public function setBucketCounts($bucketCounts)
  {
    $this->bucketCounts = $bucketCounts;
  }
  public function getBucketCounts()
  {
    return $this->bucketCounts;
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
  
  public function setExplicitBuckets(ExplicitBuckets $explicitBuckets)
  {
    $this->explicitBuckets = $explicitBuckets;
  }
  
  public function getExplicitBuckets()
  {
    return $this->explicitBuckets;
  }
  
  public function setExponentialBuckets(ExponentialBuckets $exponentialBuckets)
  {
    $this->exponentialBuckets = $exponentialBuckets;
  }
  
  public function getExponentialBuckets()
  {
    return $this->exponentialBuckets;
  }
  
  public function setLinearBuckets(LinearBuckets $linearBuckets)
  {
    $this->linearBuckets = $linearBuckets;
  }
  
  public function getLinearBuckets()
  {
    return $this->linearBuckets;
  }
  public function setMaximum($maximum)
  {
    $this->maximum = $maximum;
  }
  public function getMaximum()
  {
    return $this->maximum;
  }
  public function setMean($mean)
  {
    $this->mean = $mean;
  }
  public function getMean()
  {
    return $this->mean;
  }
  public function setMinimum($minimum)
  {
    $this->minimum = $minimum;
  }
  public function getMinimum()
  {
    return $this->minimum;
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


class_alias(Distribution::class, 'Google_Service_Networkconnectivity_Distribution');

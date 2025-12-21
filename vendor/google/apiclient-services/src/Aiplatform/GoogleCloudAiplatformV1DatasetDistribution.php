<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DatasetDistribution extends \Google\Collection
{
  protected $collection_key = 'buckets';
  protected $bucketsType = GoogleCloudAiplatformV1DatasetDistributionDistributionBucket::class;
  protected $bucketsDataType = 'array';
  
  public $max;
  
  public $mean;
  
  public $median;
  
  public $min;
  
  public $p5;
  
  public $p95;
  
  public $sum;

  
  public function setBuckets($buckets)
  {
    $this->buckets = $buckets;
  }
  
  public function getBuckets()
  {
    return $this->buckets;
  }
  public function setMax($max)
  {
    $this->max = $max;
  }
  public function getMax()
  {
    return $this->max;
  }
  public function setMean($mean)
  {
    $this->mean = $mean;
  }
  public function getMean()
  {
    return $this->mean;
  }
  public function setMedian($median)
  {
    $this->median = $median;
  }
  public function getMedian()
  {
    return $this->median;
  }
  public function setMin($min)
  {
    $this->min = $min;
  }
  public function getMin()
  {
    return $this->min;
  }
  public function setP5($p5)
  {
    $this->p5 = $p5;
  }
  public function getP5()
  {
    return $this->p5;
  }
  public function setP95($p95)
  {
    $this->p95 = $p95;
  }
  public function getP95()
  {
    return $this->p95;
  }
  public function setSum($sum)
  {
    $this->sum = $sum;
  }
  public function getSum()
  {
    return $this->sum;
  }
}


class_alias(GoogleCloudAiplatformV1DatasetDistribution::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DatasetDistribution');

<?php


namespace Google\Service\Monitoring;

class BucketOptions extends \Google\Model
{
  protected $explicitBucketsType = Explicit::class;
  protected $explicitBucketsDataType = '';
  protected $exponentialBucketsType = Exponential::class;
  protected $exponentialBucketsDataType = '';
  protected $linearBucketsType = Linear::class;
  protected $linearBucketsDataType = '';

  
  public function setExplicitBuckets(Explicit $explicitBuckets)
  {
    $this->explicitBuckets = $explicitBuckets;
  }
  
  public function getExplicitBuckets()
  {
    return $this->explicitBuckets;
  }
  
  public function setExponentialBuckets(Exponential $exponentialBuckets)
  {
    $this->exponentialBuckets = $exponentialBuckets;
  }
  
  public function getExponentialBuckets()
  {
    return $this->exponentialBuckets;
  }
  
  public function setLinearBuckets(Linear $linearBuckets)
  {
    $this->linearBuckets = $linearBuckets;
  }
  
  public function getLinearBuckets()
  {
    return $this->linearBuckets;
  }
}


class_alias(BucketOptions::class, 'Google_Service_Monitoring_BucketOptions');

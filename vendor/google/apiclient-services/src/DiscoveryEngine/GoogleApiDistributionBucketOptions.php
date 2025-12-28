<?php


namespace Google\Service\DiscoveryEngine;

class GoogleApiDistributionBucketOptions extends \Google\Model
{
  protected $explicitBucketsType = GoogleApiDistributionBucketOptionsExplicit::class;
  protected $explicitBucketsDataType = '';
  protected $exponentialBucketsType = GoogleApiDistributionBucketOptionsExponential::class;
  protected $exponentialBucketsDataType = '';
  protected $linearBucketsType = GoogleApiDistributionBucketOptionsLinear::class;
  protected $linearBucketsDataType = '';

  
  public function setExplicitBuckets(GoogleApiDistributionBucketOptionsExplicit $explicitBuckets)
  {
    $this->explicitBuckets = $explicitBuckets;
  }
  
  public function getExplicitBuckets()
  {
    return $this->explicitBuckets;
  }
  
  public function setExponentialBuckets(GoogleApiDistributionBucketOptionsExponential $exponentialBuckets)
  {
    $this->exponentialBuckets = $exponentialBuckets;
  }
  
  public function getExponentialBuckets()
  {
    return $this->exponentialBuckets;
  }
  
  public function setLinearBuckets(GoogleApiDistributionBucketOptionsLinear $linearBuckets)
  {
    $this->linearBuckets = $linearBuckets;
  }
  
  public function getLinearBuckets()
  {
    return $this->linearBuckets;
  }
}


class_alias(GoogleApiDistributionBucketOptions::class, 'Google_Service_DiscoveryEngine_GoogleApiDistributionBucketOptions');

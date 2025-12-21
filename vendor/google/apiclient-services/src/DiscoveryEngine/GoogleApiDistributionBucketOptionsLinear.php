<?php


namespace Google\Service\DiscoveryEngine;

class GoogleApiDistributionBucketOptionsLinear extends \Google\Model
{
  
  public $numFiniteBuckets;
  
  public $offset;
  
  public $width;

  
  public function setNumFiniteBuckets($numFiniteBuckets)
  {
    $this->numFiniteBuckets = $numFiniteBuckets;
  }
  
  public function getNumFiniteBuckets()
  {
    return $this->numFiniteBuckets;
  }
  public function setOffset($offset)
  {
    $this->offset = $offset;
  }
  public function getOffset()
  {
    return $this->offset;
  }
  public function setWidth($width)
  {
    $this->width = $width;
  }
  public function getWidth()
  {
    return $this->width;
  }
}


class_alias(GoogleApiDistributionBucketOptionsLinear::class, 'Google_Service_DiscoveryEngine_GoogleApiDistributionBucketOptionsLinear');

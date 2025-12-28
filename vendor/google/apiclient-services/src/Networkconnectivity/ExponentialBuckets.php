<?php


namespace Google\Service\Networkconnectivity;

class ExponentialBuckets extends \Google\Model
{
  public $growthFactor;
  public $numFiniteBuckets;
  public $scale;

  public function setGrowthFactor($growthFactor)
  {
    $this->growthFactor = $growthFactor;
  }
  public function getGrowthFactor()
  {
    return $this->growthFactor;
  }
  public function setNumFiniteBuckets($numFiniteBuckets)
  {
    $this->numFiniteBuckets = $numFiniteBuckets;
  }
  public function getNumFiniteBuckets()
  {
    return $this->numFiniteBuckets;
  }
  public function setScale($scale)
  {
    $this->scale = $scale;
  }
  public function getScale()
  {
    return $this->scale;
  }
}


class_alias(ExponentialBuckets::class, 'Google_Service_Networkconnectivity_ExponentialBuckets');

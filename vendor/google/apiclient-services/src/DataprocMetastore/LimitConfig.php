<?php


namespace Google\Service\DataprocMetastore;

class LimitConfig extends \Google\Model
{
  
  public $maxScalingFactor;
  
  public $minScalingFactor;

  
  public function setMaxScalingFactor($maxScalingFactor)
  {
    $this->maxScalingFactor = $maxScalingFactor;
  }
  
  public function getMaxScalingFactor()
  {
    return $this->maxScalingFactor;
  }
  
  public function setMinScalingFactor($minScalingFactor)
  {
    $this->minScalingFactor = $minScalingFactor;
  }
  
  public function getMinScalingFactor()
  {
    return $this->minScalingFactor;
  }
}


class_alias(LimitConfig::class, 'Google_Service_DataprocMetastore_LimitConfig');

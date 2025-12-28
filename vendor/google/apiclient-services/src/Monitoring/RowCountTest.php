<?php


namespace Google\Service\Monitoring;

class RowCountTest extends \Google\Model
{
  
  public const COMPARISON_COMPARISON_UNSPECIFIED = 'COMPARISON_UNSPECIFIED';
  
  public const COMPARISON_COMPARISON_GT = 'COMPARISON_GT';
  
  public const COMPARISON_COMPARISON_GE = 'COMPARISON_GE';
  
  public const COMPARISON_COMPARISON_LT = 'COMPARISON_LT';
  
  public const COMPARISON_COMPARISON_LE = 'COMPARISON_LE';
  
  public const COMPARISON_COMPARISON_EQ = 'COMPARISON_EQ';
  
  public const COMPARISON_COMPARISON_NE = 'COMPARISON_NE';
  
  public $comparison;
  
  public $threshold;

  
  public function setComparison($comparison)
  {
    $this->comparison = $comparison;
  }
  
  public function getComparison()
  {
    return $this->comparison;
  }
  
  public function setThreshold($threshold)
  {
    $this->threshold = $threshold;
  }
  
  public function getThreshold()
  {
    return $this->threshold;
  }
}


class_alias(RowCountTest::class, 'Google_Service_Monitoring_RowCountTest');

<?php


namespace Google\Service\MigrationCenterAPI;

class DailyResourceUsageAggregationStats extends \Google\Model
{
  
  public $average;
  
  public $median;
  
  public $ninteyFifthPercentile;
  
  public $peak;

  
  public function setAverage($average)
  {
    $this->average = $average;
  }
  
  public function getAverage()
  {
    return $this->average;
  }
  
  public function setMedian($median)
  {
    $this->median = $median;
  }
  
  public function getMedian()
  {
    return $this->median;
  }
  
  public function setNinteyFifthPercentile($ninteyFifthPercentile)
  {
    $this->ninteyFifthPercentile = $ninteyFifthPercentile;
  }
  
  public function getNinteyFifthPercentile()
  {
    return $this->ninteyFifthPercentile;
  }
  
  public function setPeak($peak)
  {
    $this->peak = $peak;
  }
  
  public function getPeak()
  {
    return $this->peak;
  }
}


class_alias(DailyResourceUsageAggregationStats::class, 'Google_Service_MigrationCenterAPI_DailyResourceUsageAggregationStats');

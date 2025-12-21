<?php


namespace Google\Service\Cloudbilling;

class AggregationInfo extends \Google\Model
{
  public const AGGREGATION_INTERVAL_AGGREGATION_INTERVAL_UNSPECIFIED = 'AGGREGATION_INTERVAL_UNSPECIFIED';
  public const AGGREGATION_INTERVAL_DAILY = 'DAILY';
  public const AGGREGATION_INTERVAL_MONTHLY = 'MONTHLY';
  public const AGGREGATION_LEVEL_AGGREGATION_LEVEL_UNSPECIFIED = 'AGGREGATION_LEVEL_UNSPECIFIED';
  public const AGGREGATION_LEVEL_ACCOUNT = 'ACCOUNT';
  public const AGGREGATION_LEVEL_PROJECT = 'PROJECT';
  
  public $aggregationCount;
  
  public $aggregationInterval;
  
  public $aggregationLevel;

  
  public function setAggregationCount($aggregationCount)
  {
    $this->aggregationCount = $aggregationCount;
  }
  
  public function getAggregationCount()
  {
    return $this->aggregationCount;
  }
  
  public function setAggregationInterval($aggregationInterval)
  {
    $this->aggregationInterval = $aggregationInterval;
  }
  
  public function getAggregationInterval()
  {
    return $this->aggregationInterval;
  }
  
  public function setAggregationLevel($aggregationLevel)
  {
    $this->aggregationLevel = $aggregationLevel;
  }
  
  public function getAggregationLevel()
  {
    return $this->aggregationLevel;
  }
}


class_alias(AggregationInfo::class, 'Google_Service_Cloudbilling_AggregationInfo');

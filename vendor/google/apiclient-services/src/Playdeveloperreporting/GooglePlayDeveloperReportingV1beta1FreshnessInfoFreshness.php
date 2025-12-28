<?php


namespace Google\Service\Playdeveloperreporting;

class GooglePlayDeveloperReportingV1beta1FreshnessInfoFreshness extends \Google\Model
{
  
  public const AGGREGATION_PERIOD_AGGREGATION_PERIOD_UNSPECIFIED = 'AGGREGATION_PERIOD_UNSPECIFIED';
  
  public const AGGREGATION_PERIOD_HOURLY = 'HOURLY';
  
  public const AGGREGATION_PERIOD_DAILY = 'DAILY';
  
  public const AGGREGATION_PERIOD_FULL_RANGE = 'FULL_RANGE';
  
  public $aggregationPeriod;
  protected $latestEndTimeType = GoogleTypeDateTime::class;
  protected $latestEndTimeDataType = '';

  
  public function setAggregationPeriod($aggregationPeriod)
  {
    $this->aggregationPeriod = $aggregationPeriod;
  }
  
  public function getAggregationPeriod()
  {
    return $this->aggregationPeriod;
  }
  
  public function setLatestEndTime(GoogleTypeDateTime $latestEndTime)
  {
    $this->latestEndTime = $latestEndTime;
  }
  
  public function getLatestEndTime()
  {
    return $this->latestEndTime;
  }
}


class_alias(GooglePlayDeveloperReportingV1beta1FreshnessInfoFreshness::class, 'Google_Service_Playdeveloperreporting_GooglePlayDeveloperReportingV1beta1FreshnessInfoFreshness');

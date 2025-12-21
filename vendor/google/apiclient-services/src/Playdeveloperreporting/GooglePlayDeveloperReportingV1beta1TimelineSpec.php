<?php


namespace Google\Service\Playdeveloperreporting;

class GooglePlayDeveloperReportingV1beta1TimelineSpec extends \Google\Model
{
  
  public const AGGREGATION_PERIOD_AGGREGATION_PERIOD_UNSPECIFIED = 'AGGREGATION_PERIOD_UNSPECIFIED';
  
  public const AGGREGATION_PERIOD_HOURLY = 'HOURLY';
  
  public const AGGREGATION_PERIOD_DAILY = 'DAILY';
  
  public const AGGREGATION_PERIOD_FULL_RANGE = 'FULL_RANGE';
  
  public $aggregationPeriod;
  protected $endTimeType = GoogleTypeDateTime::class;
  protected $endTimeDataType = '';
  protected $startTimeType = GoogleTypeDateTime::class;
  protected $startTimeDataType = '';

  
  public function setAggregationPeriod($aggregationPeriod)
  {
    $this->aggregationPeriod = $aggregationPeriod;
  }
  
  public function getAggregationPeriod()
  {
    return $this->aggregationPeriod;
  }
  
  public function setEndTime(GoogleTypeDateTime $endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setStartTime(GoogleTypeDateTime $startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(GooglePlayDeveloperReportingV1beta1TimelineSpec::class, 'Google_Service_Playdeveloperreporting_GooglePlayDeveloperReportingV1beta1TimelineSpec');

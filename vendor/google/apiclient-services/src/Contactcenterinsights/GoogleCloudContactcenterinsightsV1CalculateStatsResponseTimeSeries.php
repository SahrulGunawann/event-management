<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1CalculateStatsResponseTimeSeries extends \Google\Collection
{
  protected $collection_key = 'points';
  
  public $intervalDuration;
  protected $pointsType = GoogleCloudContactcenterinsightsV1CalculateStatsResponseTimeSeriesInterval::class;
  protected $pointsDataType = 'array';

  
  public function setIntervalDuration($intervalDuration)
  {
    $this->intervalDuration = $intervalDuration;
  }
  
  public function getIntervalDuration()
  {
    return $this->intervalDuration;
  }
  
  public function setPoints($points)
  {
    $this->points = $points;
  }
  
  public function getPoints()
  {
    return $this->points;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1CalculateStatsResponseTimeSeries::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1CalculateStatsResponseTimeSeries');

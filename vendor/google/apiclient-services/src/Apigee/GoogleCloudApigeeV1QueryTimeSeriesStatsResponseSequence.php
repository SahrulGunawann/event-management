<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1QueryTimeSeriesStatsResponseSequence extends \Google\Collection
{
  protected $collection_key = 'points';
  
  public $dimensions;
  
  public $points;

  
  public function setDimensions($dimensions)
  {
    $this->dimensions = $dimensions;
  }
  
  public function getDimensions()
  {
    return $this->dimensions;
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


class_alias(GoogleCloudApigeeV1QueryTimeSeriesStatsResponseSequence::class, 'Google_Service_Apigee_GoogleCloudApigeeV1QueryTimeSeriesStatsResponseSequence');

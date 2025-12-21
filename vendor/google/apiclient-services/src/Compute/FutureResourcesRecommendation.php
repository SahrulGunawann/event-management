<?php


namespace Google\Service\Compute;

class FutureResourcesRecommendation extends \Google\Model
{
  
  public const RECOMMENDATION_TYPE_FUTURE_RESERVATION = 'FUTURE_RESERVATION';
  
  public const RECOMMENDATION_TYPE_RECOMMENDATION_TYPE_UNSPECIFIED = 'RECOMMENDATION_TYPE_UNSPECIFIED';
  
  public $endTime;
  
  public $location;
  protected $otherLocationsType = FutureResourcesRecommendationOtherLocation::class;
  protected $otherLocationsDataType = 'map';
  
  public $recommendationId;
  
  public $recommendationType;
  
  public $startTime;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setOtherLocations($otherLocations)
  {
    $this->otherLocations = $otherLocations;
  }
  
  public function getOtherLocations()
  {
    return $this->otherLocations;
  }
  
  public function setRecommendationId($recommendationId)
  {
    $this->recommendationId = $recommendationId;
  }
  
  public function getRecommendationId()
  {
    return $this->recommendationId;
  }
  
  public function setRecommendationType($recommendationType)
  {
    $this->recommendationType = $recommendationType;
  }
  
  public function getRecommendationType()
  {
    return $this->recommendationType;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(FutureResourcesRecommendation::class, 'Google_Service_Compute_FutureResourcesRecommendation');

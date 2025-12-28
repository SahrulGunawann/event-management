<?php


namespace Google\Service\CloudVideoIntelligence;

class GoogleCloudVideointelligenceV1p1beta1VideoSegment extends \Google\Model
{
  
  public $endTimeOffset;
  
  public $startTimeOffset;

  
  public function setEndTimeOffset($endTimeOffset)
  {
    $this->endTimeOffset = $endTimeOffset;
  }
  
  public function getEndTimeOffset()
  {
    return $this->endTimeOffset;
  }
  
  public function setStartTimeOffset($startTimeOffset)
  {
    $this->startTimeOffset = $startTimeOffset;
  }
  
  public function getStartTimeOffset()
  {
    return $this->startTimeOffset;
  }
}


class_alias(GoogleCloudVideointelligenceV1p1beta1VideoSegment::class, 'Google_Service_CloudVideoIntelligence_GoogleCloudVideointelligenceV1p1beta1VideoSegment');

<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1TimeSegment extends \Google\Model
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


class_alias(GoogleCloudDatalabelingV1beta1TimeSegment::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1TimeSegment');

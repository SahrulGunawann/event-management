<?php


namespace Google\Service\StreetViewPublish;

class GpsDataGapFailureDetails extends \Google\Model
{
  
  public $gapDuration;
  
  public $gapStartTime;

  
  public function setGapDuration($gapDuration)
  {
    $this->gapDuration = $gapDuration;
  }
  
  public function getGapDuration()
  {
    return $this->gapDuration;
  }
  
  public function setGapStartTime($gapStartTime)
  {
    $this->gapStartTime = $gapStartTime;
  }
  
  public function getGapStartTime()
  {
    return $this->gapStartTime;
  }
}


class_alias(GpsDataGapFailureDetails::class, 'Google_Service_StreetViewPublish_GpsDataGapFailureDetails');

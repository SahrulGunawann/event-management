<?php


namespace Google\Service\StreetViewPublish;

class NoOverlapGpsFailureDetails extends \Google\Model
{
  
  public $gpsEndTime;
  
  public $gpsStartTime;
  
  public $videoEndTime;
  
  public $videoStartTime;

  
  public function setGpsEndTime($gpsEndTime)
  {
    $this->gpsEndTime = $gpsEndTime;
  }
  
  public function getGpsEndTime()
  {
    return $this->gpsEndTime;
  }
  
  public function setGpsStartTime($gpsStartTime)
  {
    $this->gpsStartTime = $gpsStartTime;
  }
  
  public function getGpsStartTime()
  {
    return $this->gpsStartTime;
  }
  
  public function setVideoEndTime($videoEndTime)
  {
    $this->videoEndTime = $videoEndTime;
  }
  
  public function getVideoEndTime()
  {
    return $this->videoEndTime;
  }
  
  public function setVideoStartTime($videoStartTime)
  {
    $this->videoStartTime = $videoStartTime;
  }
  
  public function getVideoStartTime()
  {
    return $this->videoStartTime;
  }
}


class_alias(NoOverlapGpsFailureDetails::class, 'Google_Service_StreetViewPublish_NoOverlapGpsFailureDetails');

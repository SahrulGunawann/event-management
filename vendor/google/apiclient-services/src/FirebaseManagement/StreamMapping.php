<?php


namespace Google\Service\FirebaseManagement;

class StreamMapping extends \Google\Model
{
  
  public $app;
  
  public $measurementId;
  
  public $streamId;

  
  public function setApp($app)
  {
    $this->app = $app;
  }
  
  public function getApp()
  {
    return $this->app;
  }
  
  public function setMeasurementId($measurementId)
  {
    $this->measurementId = $measurementId;
  }
  
  public function getMeasurementId()
  {
    return $this->measurementId;
  }
  
  public function setStreamId($streamId)
  {
    $this->streamId = $streamId;
  }
  
  public function getStreamId()
  {
    return $this->streamId;
  }
}


class_alias(StreamMapping::class, 'Google_Service_FirebaseManagement_StreamMapping');

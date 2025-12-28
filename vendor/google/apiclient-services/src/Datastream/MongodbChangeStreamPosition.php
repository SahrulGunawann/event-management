<?php


namespace Google\Service\Datastream;

class MongodbChangeStreamPosition extends \Google\Model
{
  
  public $startTime;

  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(MongodbChangeStreamPosition::class, 'Google_Service_Datastream_MongodbChangeStreamPosition');

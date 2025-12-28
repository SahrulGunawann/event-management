<?php


namespace Google\Service\Pubsub;

class SeekRequest extends \Google\Model
{
  
  public $snapshot;
  
  public $time;

  
  public function setSnapshot($snapshot)
  {
    $this->snapshot = $snapshot;
  }
  
  public function getSnapshot()
  {
    return $this->snapshot;
  }
  
  public function setTime($time)
  {
    $this->time = $time;
  }
  
  public function getTime()
  {
    return $this->time;
  }
}


class_alias(SeekRequest::class, 'Google_Service_Pubsub_SeekRequest');

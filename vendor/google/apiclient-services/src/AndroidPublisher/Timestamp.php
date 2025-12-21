<?php


namespace Google\Service\AndroidPublisher;

class Timestamp extends \Google\Model
{
  
  public $nanos;
  
  public $seconds;

  
  public function setNanos($nanos)
  {
    $this->nanos = $nanos;
  }
  
  public function getNanos()
  {
    return $this->nanos;
  }
  
  public function setSeconds($seconds)
  {
    $this->seconds = $seconds;
  }
  
  public function getSeconds()
  {
    return $this->seconds;
  }
}


class_alias(Timestamp::class, 'Google_Service_AndroidPublisher_Timestamp');

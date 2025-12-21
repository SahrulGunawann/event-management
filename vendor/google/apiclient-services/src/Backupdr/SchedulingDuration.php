<?php


namespace Google\Service\Backupdr;

class SchedulingDuration extends \Google\Model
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


class_alias(SchedulingDuration::class, 'Google_Service_Backupdr_SchedulingDuration');

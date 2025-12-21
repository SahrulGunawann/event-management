<?php


namespace Google\Service\Dataflow;

class CPUTime extends \Google\Model
{
  
  public $rate;
  
  public $timestamp;
  
  public $totalMs;

  public function setRate($rate)
  {
    $this->rate = $rate;
  }
  public function getRate()
  {
    return $this->rate;
  }
  
  public function setTimestamp($timestamp)
  {
    $this->timestamp = $timestamp;
  }
  
  public function getTimestamp()
  {
    return $this->timestamp;
  }
  
  public function setTotalMs($totalMs)
  {
    $this->totalMs = $totalMs;
  }
  
  public function getTotalMs()
  {
    return $this->totalMs;
  }
}


class_alias(CPUTime::class, 'Google_Service_Dataflow_CPUTime');

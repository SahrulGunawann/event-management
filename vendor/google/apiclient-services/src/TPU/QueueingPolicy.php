<?php


namespace Google\Service\TPU;

class QueueingPolicy extends \Google\Model
{
  
  public $validAfterDuration;
  
  public $validAfterTime;
  protected $validIntervalType = Interval::class;
  protected $validIntervalDataType = '';
  
  public $validUntilDuration;
  
  public $validUntilTime;

  
  public function setValidAfterDuration($validAfterDuration)
  {
    $this->validAfterDuration = $validAfterDuration;
  }
  
  public function getValidAfterDuration()
  {
    return $this->validAfterDuration;
  }
  
  public function setValidAfterTime($validAfterTime)
  {
    $this->validAfterTime = $validAfterTime;
  }
  
  public function getValidAfterTime()
  {
    return $this->validAfterTime;
  }
  
  public function setValidInterval(Interval $validInterval)
  {
    $this->validInterval = $validInterval;
  }
  
  public function getValidInterval()
  {
    return $this->validInterval;
  }
  
  public function setValidUntilDuration($validUntilDuration)
  {
    $this->validUntilDuration = $validUntilDuration;
  }
  
  public function getValidUntilDuration()
  {
    return $this->validUntilDuration;
  }
  
  public function setValidUntilTime($validUntilTime)
  {
    $this->validUntilTime = $validUntilTime;
  }
  
  public function getValidUntilTime()
  {
    return $this->validUntilTime;
  }
}


class_alias(QueueingPolicy::class, 'Google_Service_TPU_QueueingPolicy');

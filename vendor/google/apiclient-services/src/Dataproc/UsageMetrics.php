<?php


namespace Google\Service\Dataproc;

class UsageMetrics extends \Google\Model
{
  
  public $acceleratorType;
  
  public $milliAcceleratorSeconds;
  
  public $milliDcuSeconds;
  
  public $shuffleStorageGbSeconds;
  
  public $updateTime;

  
  public function setAcceleratorType($acceleratorType)
  {
    $this->acceleratorType = $acceleratorType;
  }
  
  public function getAcceleratorType()
  {
    return $this->acceleratorType;
  }
  
  public function setMilliAcceleratorSeconds($milliAcceleratorSeconds)
  {
    $this->milliAcceleratorSeconds = $milliAcceleratorSeconds;
  }
  
  public function getMilliAcceleratorSeconds()
  {
    return $this->milliAcceleratorSeconds;
  }
  
  public function setMilliDcuSeconds($milliDcuSeconds)
  {
    $this->milliDcuSeconds = $milliDcuSeconds;
  }
  
  public function getMilliDcuSeconds()
  {
    return $this->milliDcuSeconds;
  }
  
  public function setShuffleStorageGbSeconds($shuffleStorageGbSeconds)
  {
    $this->shuffleStorageGbSeconds = $shuffleStorageGbSeconds;
  }
  
  public function getShuffleStorageGbSeconds()
  {
    return $this->shuffleStorageGbSeconds;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(UsageMetrics::class, 'Google_Service_Dataproc_UsageMetrics');

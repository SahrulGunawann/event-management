<?php


namespace Google\Service\Container;

class UpgradeDetails extends \Google\Model
{
  
  public const START_TYPE_START_TYPE_UNSPECIFIED = 'START_TYPE_UNSPECIFIED';
  
  public const START_TYPE_AUTOMATIC = 'AUTOMATIC';
  
  public const START_TYPE_MANUAL = 'MANUAL';
  
  public const STATE_UNKNOWN = 'UNKNOWN';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_CANCELED = 'CANCELED';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public $endTime;
  
  public $initialVersion;
  
  public $startTime;
  
  public $startType;
  
  public $state;
  
  public $targetVersion;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setInitialVersion($initialVersion)
  {
    $this->initialVersion = $initialVersion;
  }
  
  public function getInitialVersion()
  {
    return $this->initialVersion;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setStartType($startType)
  {
    $this->startType = $startType;
  }
  
  public function getStartType()
  {
    return $this->startType;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTargetVersion($targetVersion)
  {
    $this->targetVersion = $targetVersion;
  }
  
  public function getTargetVersion()
  {
    return $this->targetVersion;
  }
}


class_alias(UpgradeDetails::class, 'Google_Service_Container_UpgradeDetails');

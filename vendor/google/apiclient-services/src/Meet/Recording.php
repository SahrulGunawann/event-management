<?php


namespace Google\Service\Meet;

class Recording extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_STARTED = 'STARTED';
  
  public const STATE_ENDED = 'ENDED';
  
  public const STATE_FILE_GENERATED = 'FILE_GENERATED';
  protected $driveDestinationType = DriveDestination::class;
  protected $driveDestinationDataType = '';
  
  public $endTime;
  
  public $name;
  
  public $startTime;
  
  public $state;

  
  public function setDriveDestination(DriveDestination $driveDestination)
  {
    $this->driveDestination = $driveDestination;
  }
  
  public function getDriveDestination()
  {
    return $this->driveDestination;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(Recording::class, 'Google_Service_Meet_Recording');

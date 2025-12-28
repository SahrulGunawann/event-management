<?php


namespace Google\Service\CCAIPlatform;

class EventTemplate extends \Google\Model
{
  
  public $durationMinutes;
  
  public $id;
  
  public $maximumMinutesAfterShiftStart;
  
  public $minimumMinutesAfterShiftStart;
  
  public $startTimeIncrementMinutes;

  
  public function setDurationMinutes($durationMinutes)
  {
    $this->durationMinutes = $durationMinutes;
  }
  
  public function getDurationMinutes()
  {
    return $this->durationMinutes;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setMaximumMinutesAfterShiftStart($maximumMinutesAfterShiftStart)
  {
    $this->maximumMinutesAfterShiftStart = $maximumMinutesAfterShiftStart;
  }
  
  public function getMaximumMinutesAfterShiftStart()
  {
    return $this->maximumMinutesAfterShiftStart;
  }
  
  public function setMinimumMinutesAfterShiftStart($minimumMinutesAfterShiftStart)
  {
    $this->minimumMinutesAfterShiftStart = $minimumMinutesAfterShiftStart;
  }
  
  public function getMinimumMinutesAfterShiftStart()
  {
    return $this->minimumMinutesAfterShiftStart;
  }
  
  public function setStartTimeIncrementMinutes($startTimeIncrementMinutes)
  {
    $this->startTimeIncrementMinutes = $startTimeIncrementMinutes;
  }
  
  public function getStartTimeIncrementMinutes()
  {
    return $this->startTimeIncrementMinutes;
  }
}


class_alias(EventTemplate::class, 'Google_Service_CCAIPlatform_EventTemplate');

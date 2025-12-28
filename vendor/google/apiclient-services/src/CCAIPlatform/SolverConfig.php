<?php


namespace Google\Service\CCAIPlatform;

class SolverConfig extends \Google\Model
{
  
  public const SCHEDULE_TYPE_SCHEDULE_TYPE_UNSPECIFIED = 'SCHEDULE_TYPE_UNSPECIFIED';
  
  public const SCHEDULE_TYPE_SINGLE_SHIFT = 'SINGLE_SHIFT';
  
  public const SCHEDULE_TYPE_WEEKLY_WITH_FIXED_EVENTS = 'WEEKLY_WITH_FIXED_EVENTS';
  
  public const SCHEDULE_TYPE_WEEKLY_WITH_VARIABLE_EVENTS = 'WEEKLY_WITH_VARIABLE_EVENTS';
  
  public $maximumProcessingDuration;
  
  public $scheduleType;

  
  public function setMaximumProcessingDuration($maximumProcessingDuration)
  {
    $this->maximumProcessingDuration = $maximumProcessingDuration;
  }
  
  public function getMaximumProcessingDuration()
  {
    return $this->maximumProcessingDuration;
  }
  
  public function setScheduleType($scheduleType)
  {
    $this->scheduleType = $scheduleType;
  }
  
  public function getScheduleType()
  {
    return $this->scheduleType;
  }
}


class_alias(SolverConfig::class, 'Google_Service_CCAIPlatform_SolverConfig');

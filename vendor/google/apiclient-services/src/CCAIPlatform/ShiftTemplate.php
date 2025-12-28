<?php


namespace Google\Service\CCAIPlatform;

class ShiftTemplate extends \Google\Collection
{
  protected $collection_key = 'eventTemplates';
  
  public $assignableEmployeeIds;
  
  public $daysOffCountPerWeek;
  protected $daysOffDatesType = DateList::class;
  protected $daysOffDatesDataType = '';
  
  public $durationMinutes;
  protected $earliestStartTimeType = TimeOfDay::class;
  protected $earliestStartTimeDataType = '';
  protected $eventTemplatesType = EventTemplate::class;
  protected $eventTemplatesDataType = 'array';
  
  public $id;
  protected $latestStartTimeType = TimeOfDay::class;
  protected $latestStartTimeDataType = '';
  
  public $maximumEmployeeCount;
  
  public $minimumEmployeeCount;
  
  public $minimumIntereventGapMinutes;
  
  public $startTimeIncrementMinutes;

  
  public function setAssignableEmployeeIds($assignableEmployeeIds)
  {
    $this->assignableEmployeeIds = $assignableEmployeeIds;
  }
  
  public function getAssignableEmployeeIds()
  {
    return $this->assignableEmployeeIds;
  }
  
  public function setDaysOffCountPerWeek($daysOffCountPerWeek)
  {
    $this->daysOffCountPerWeek = $daysOffCountPerWeek;
  }
  
  public function getDaysOffCountPerWeek()
  {
    return $this->daysOffCountPerWeek;
  }
  
  public function setDaysOffDates(DateList $daysOffDates)
  {
    $this->daysOffDates = $daysOffDates;
  }
  
  public function getDaysOffDates()
  {
    return $this->daysOffDates;
  }
  
  public function setDurationMinutes($durationMinutes)
  {
    $this->durationMinutes = $durationMinutes;
  }
  
  public function getDurationMinutes()
  {
    return $this->durationMinutes;
  }
  
  public function setEarliestStartTime(TimeOfDay $earliestStartTime)
  {
    $this->earliestStartTime = $earliestStartTime;
  }
  
  public function getEarliestStartTime()
  {
    return $this->earliestStartTime;
  }
  
  public function setEventTemplates($eventTemplates)
  {
    $this->eventTemplates = $eventTemplates;
  }
  
  public function getEventTemplates()
  {
    return $this->eventTemplates;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLatestStartTime(TimeOfDay $latestStartTime)
  {
    $this->latestStartTime = $latestStartTime;
  }
  
  public function getLatestStartTime()
  {
    return $this->latestStartTime;
  }
  
  public function setMaximumEmployeeCount($maximumEmployeeCount)
  {
    $this->maximumEmployeeCount = $maximumEmployeeCount;
  }
  
  public function getMaximumEmployeeCount()
  {
    return $this->maximumEmployeeCount;
  }
  
  public function setMinimumEmployeeCount($minimumEmployeeCount)
  {
    $this->minimumEmployeeCount = $minimumEmployeeCount;
  }
  
  public function getMinimumEmployeeCount()
  {
    return $this->minimumEmployeeCount;
  }
  
  public function setMinimumIntereventGapMinutes($minimumIntereventGapMinutes)
  {
    $this->minimumIntereventGapMinutes = $minimumIntereventGapMinutes;
  }
  
  public function getMinimumIntereventGapMinutes()
  {
    return $this->minimumIntereventGapMinutes;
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


class_alias(ShiftTemplate::class, 'Google_Service_CCAIPlatform_ShiftTemplate');

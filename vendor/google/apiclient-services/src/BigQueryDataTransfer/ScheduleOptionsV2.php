<?php


namespace Google\Service\BigQueryDataTransfer;

class ScheduleOptionsV2 extends \Google\Model
{
  protected $eventDrivenScheduleType = EventDrivenSchedule::class;
  protected $eventDrivenScheduleDataType = '';
  protected $manualScheduleType = ManualSchedule::class;
  protected $manualScheduleDataType = '';
  protected $timeBasedScheduleType = TimeBasedSchedule::class;
  protected $timeBasedScheduleDataType = '';

  
  public function setEventDrivenSchedule(EventDrivenSchedule $eventDrivenSchedule)
  {
    $this->eventDrivenSchedule = $eventDrivenSchedule;
  }
  
  public function getEventDrivenSchedule()
  {
    return $this->eventDrivenSchedule;
  }
  
  public function setManualSchedule(ManualSchedule $manualSchedule)
  {
    $this->manualSchedule = $manualSchedule;
  }
  
  public function getManualSchedule()
  {
    return $this->manualSchedule;
  }
  
  public function setTimeBasedSchedule(TimeBasedSchedule $timeBasedSchedule)
  {
    $this->timeBasedSchedule = $timeBasedSchedule;
  }
  
  public function getTimeBasedSchedule()
  {
    return $this->timeBasedSchedule;
  }
}


class_alias(ScheduleOptionsV2::class, 'Google_Service_BigQueryDataTransfer_ScheduleOptionsV2');

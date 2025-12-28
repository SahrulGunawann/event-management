<?php


namespace Google\Service\CloudFilestore;

class WeeklyCycle extends \Google\Collection
{
  protected $collection_key = 'schedule';
  protected $scheduleType = Schedule::class;
  protected $scheduleDataType = 'array';

  
  public function setSchedule($schedule)
  {
    $this->schedule = $schedule;
  }
  
  public function getSchedule()
  {
    return $this->schedule;
  }
}


class_alias(WeeklyCycle::class, 'Google_Service_CloudFilestore_WeeklyCycle');

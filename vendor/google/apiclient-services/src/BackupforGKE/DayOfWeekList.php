<?php


namespace Google\Service\BackupforGKE;

class DayOfWeekList extends \Google\Collection
{
  protected $collection_key = 'daysOfWeek';
  
  public $daysOfWeek;

  
  public function setDaysOfWeek($daysOfWeek)
  {
    $this->daysOfWeek = $daysOfWeek;
  }
  
  public function getDaysOfWeek()
  {
    return $this->daysOfWeek;
  }
}


class_alias(DayOfWeekList::class, 'Google_Service_BackupforGKE_DayOfWeekList');

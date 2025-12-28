<?php


namespace Google\Service\VMwareEngine;

class Constraints extends \Google\Collection
{
  protected $collection_key = 'disallowedIntervals';
  protected $disallowedIntervalsType = WeeklyTimeInterval::class;
  protected $disallowedIntervalsDataType = 'array';
  
  public $minHoursDay;
  
  public $minHoursWeek;
  protected $rescheduleDateRangeType = Interval::class;
  protected $rescheduleDateRangeDataType = '';

  
  public function setDisallowedIntervals($disallowedIntervals)
  {
    $this->disallowedIntervals = $disallowedIntervals;
  }
  
  public function getDisallowedIntervals()
  {
    return $this->disallowedIntervals;
  }
  
  public function setMinHoursDay($minHoursDay)
  {
    $this->minHoursDay = $minHoursDay;
  }
  
  public function getMinHoursDay()
  {
    return $this->minHoursDay;
  }
  
  public function setMinHoursWeek($minHoursWeek)
  {
    $this->minHoursWeek = $minHoursWeek;
  }
  
  public function getMinHoursWeek()
  {
    return $this->minHoursWeek;
  }
  
  public function setRescheduleDateRange(Interval $rescheduleDateRange)
  {
    $this->rescheduleDateRange = $rescheduleDateRange;
  }
  
  public function getRescheduleDateRange()
  {
    return $this->rescheduleDateRange;
  }
}


class_alias(Constraints::class, 'Google_Service_VMwareEngine_Constraints');

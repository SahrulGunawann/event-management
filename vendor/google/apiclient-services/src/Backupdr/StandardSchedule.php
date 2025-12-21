<?php


namespace Google\Service\Backupdr;

class StandardSchedule extends \Google\Collection
{
  
  public const RECURRENCE_TYPE_RECURRENCE_TYPE_UNSPECIFIED = 'RECURRENCE_TYPE_UNSPECIFIED';
  
  public const RECURRENCE_TYPE_HOURLY = 'HOURLY';
  
  public const RECURRENCE_TYPE_DAILY = 'DAILY';
  
  public const RECURRENCE_TYPE_WEEKLY = 'WEEKLY';
  
  public const RECURRENCE_TYPE_MONTHLY = 'MONTHLY';
  
  public const RECURRENCE_TYPE_YEARLY = 'YEARLY';
  protected $collection_key = 'months';
  protected $backupWindowType = BackupWindow::class;
  protected $backupWindowDataType = '';
  
  public $daysOfMonth;
  
  public $daysOfWeek;
  
  public $hourlyFrequency;
  
  public $months;
  
  public $recurrenceType;
  
  public $timeZone;
  protected $weekDayOfMonthType = WeekDayOfMonth::class;
  protected $weekDayOfMonthDataType = '';

  
  public function setBackupWindow(BackupWindow $backupWindow)
  {
    $this->backupWindow = $backupWindow;
  }
  
  public function getBackupWindow()
  {
    return $this->backupWindow;
  }
  
  public function setDaysOfMonth($daysOfMonth)
  {
    $this->daysOfMonth = $daysOfMonth;
  }
  
  public function getDaysOfMonth()
  {
    return $this->daysOfMonth;
  }
  
  public function setDaysOfWeek($daysOfWeek)
  {
    $this->daysOfWeek = $daysOfWeek;
  }
  
  public function getDaysOfWeek()
  {
    return $this->daysOfWeek;
  }
  
  public function setHourlyFrequency($hourlyFrequency)
  {
    $this->hourlyFrequency = $hourlyFrequency;
  }
  
  public function getHourlyFrequency()
  {
    return $this->hourlyFrequency;
  }
  
  public function setMonths($months)
  {
    $this->months = $months;
  }
  
  public function getMonths()
  {
    return $this->months;
  }
  
  public function setRecurrenceType($recurrenceType)
  {
    $this->recurrenceType = $recurrenceType;
  }
  
  public function getRecurrenceType()
  {
    return $this->recurrenceType;
  }
  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
  
  public function setWeekDayOfMonth(WeekDayOfMonth $weekDayOfMonth)
  {
    $this->weekDayOfMonth = $weekDayOfMonth;
  }
  
  public function getWeekDayOfMonth()
  {
    return $this->weekDayOfMonth;
  }
}


class_alias(StandardSchedule::class, 'Google_Service_Backupdr_StandardSchedule');

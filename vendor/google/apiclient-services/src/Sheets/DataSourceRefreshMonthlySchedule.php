<?php


namespace Google\Service\Sheets;

class DataSourceRefreshMonthlySchedule extends \Google\Collection
{
  protected $collection_key = 'daysOfMonth';
  
  public $daysOfMonth;
  protected $startTimeType = TimeOfDay::class;
  protected $startTimeDataType = '';

  
  public function setDaysOfMonth($daysOfMonth)
  {
    $this->daysOfMonth = $daysOfMonth;
  }
  
  public function getDaysOfMonth()
  {
    return $this->daysOfMonth;
  }
  
  public function setStartTime(TimeOfDay $startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(DataSourceRefreshMonthlySchedule::class, 'Google_Service_Sheets_DataSourceRefreshMonthlySchedule');

<?php


namespace Google\Service\Sheets;

class DataSourceRefreshDailySchedule extends \Google\Model
{
  protected $startTimeType = TimeOfDay::class;
  protected $startTimeDataType = '';

  
  public function setStartTime(TimeOfDay $startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(DataSourceRefreshDailySchedule::class, 'Google_Service_Sheets_DataSourceRefreshDailySchedule');

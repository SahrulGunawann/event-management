<?php


namespace Google\Service\Sheets;

class DataSourceRefreshSchedule extends \Google\Model
{
  
  public const REFRESH_SCOPE_DATA_SOURCE_REFRESH_SCOPE_UNSPECIFIED = 'DATA_SOURCE_REFRESH_SCOPE_UNSPECIFIED';
  
  public const REFRESH_SCOPE_ALL_DATA_SOURCES = 'ALL_DATA_SOURCES';
  protected $dailyScheduleType = DataSourceRefreshDailySchedule::class;
  protected $dailyScheduleDataType = '';
  
  public $enabled;
  protected $monthlyScheduleType = DataSourceRefreshMonthlySchedule::class;
  protected $monthlyScheduleDataType = '';
  protected $nextRunType = Interval::class;
  protected $nextRunDataType = '';
  
  public $refreshScope;
  protected $weeklyScheduleType = DataSourceRefreshWeeklySchedule::class;
  protected $weeklyScheduleDataType = '';

  
  public function setDailySchedule(DataSourceRefreshDailySchedule $dailySchedule)
  {
    $this->dailySchedule = $dailySchedule;
  }
  
  public function getDailySchedule()
  {
    return $this->dailySchedule;
  }
  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setMonthlySchedule(DataSourceRefreshMonthlySchedule $monthlySchedule)
  {
    $this->monthlySchedule = $monthlySchedule;
  }
  
  public function getMonthlySchedule()
  {
    return $this->monthlySchedule;
  }
  
  public function setNextRun(Interval $nextRun)
  {
    $this->nextRun = $nextRun;
  }
  
  public function getNextRun()
  {
    return $this->nextRun;
  }
  
  public function setRefreshScope($refreshScope)
  {
    $this->refreshScope = $refreshScope;
  }
  
  public function getRefreshScope()
  {
    return $this->refreshScope;
  }
  
  public function setWeeklySchedule(DataSourceRefreshWeeklySchedule $weeklySchedule)
  {
    $this->weeklySchedule = $weeklySchedule;
  }
  
  public function getWeeklySchedule()
  {
    return $this->weeklySchedule;
  }
}


class_alias(DataSourceRefreshSchedule::class, 'Google_Service_Sheets_DataSourceRefreshSchedule');

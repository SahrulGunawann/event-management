<?php


namespace Google\Service\NetAppFiles;

class SnapshotPolicy extends \Google\Model
{
  protected $dailyScheduleType = DailySchedule::class;
  protected $dailyScheduleDataType = '';
  
  public $enabled;
  protected $hourlyScheduleType = HourlySchedule::class;
  protected $hourlyScheduleDataType = '';
  protected $monthlyScheduleType = MonthlySchedule::class;
  protected $monthlyScheduleDataType = '';
  protected $weeklyScheduleType = WeeklySchedule::class;
  protected $weeklyScheduleDataType = '';

  
  public function setDailySchedule(DailySchedule $dailySchedule)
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
  
  public function setHourlySchedule(HourlySchedule $hourlySchedule)
  {
    $this->hourlySchedule = $hourlySchedule;
  }
  
  public function getHourlySchedule()
  {
    return $this->hourlySchedule;
  }
  
  public function setMonthlySchedule(MonthlySchedule $monthlySchedule)
  {
    $this->monthlySchedule = $monthlySchedule;
  }
  
  public function getMonthlySchedule()
  {
    return $this->monthlySchedule;
  }
  
  public function setWeeklySchedule(WeeklySchedule $weeklySchedule)
  {
    $this->weeklySchedule = $weeklySchedule;
  }
  
  public function getWeeklySchedule()
  {
    return $this->weeklySchedule;
  }
}


class_alias(SnapshotPolicy::class, 'Google_Service_NetAppFiles_SnapshotPolicy');

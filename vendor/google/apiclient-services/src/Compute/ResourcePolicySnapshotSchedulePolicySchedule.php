<?php


namespace Google\Service\Compute;

class ResourcePolicySnapshotSchedulePolicySchedule extends \Google\Model
{
  protected $dailyScheduleType = ResourcePolicyDailyCycle::class;
  protected $dailyScheduleDataType = '';
  protected $hourlyScheduleType = ResourcePolicyHourlyCycle::class;
  protected $hourlyScheduleDataType = '';
  protected $weeklyScheduleType = ResourcePolicyWeeklyCycle::class;
  protected $weeklyScheduleDataType = '';

  
  public function setDailySchedule(ResourcePolicyDailyCycle $dailySchedule)
  {
    $this->dailySchedule = $dailySchedule;
  }
  
  public function getDailySchedule()
  {
    return $this->dailySchedule;
  }
  
  public function setHourlySchedule(ResourcePolicyHourlyCycle $hourlySchedule)
  {
    $this->hourlySchedule = $hourlySchedule;
  }
  
  public function getHourlySchedule()
  {
    return $this->hourlySchedule;
  }
  
  public function setWeeklySchedule(ResourcePolicyWeeklyCycle $weeklySchedule)
  {
    $this->weeklySchedule = $weeklySchedule;
  }
  
  public function getWeeklySchedule()
  {
    return $this->weeklySchedule;
  }
}


class_alias(ResourcePolicySnapshotSchedulePolicySchedule::class, 'Google_Service_Compute_ResourcePolicySnapshotSchedulePolicySchedule');

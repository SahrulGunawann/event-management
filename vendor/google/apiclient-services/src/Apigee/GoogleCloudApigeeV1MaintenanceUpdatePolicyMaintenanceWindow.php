<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1MaintenanceUpdatePolicyMaintenanceWindow extends \Google\Model
{
  
  public const DAY_DAY_OF_WEEK_UNSPECIFIED = 'DAY_OF_WEEK_UNSPECIFIED';
  
  public const DAY_MONDAY = 'MONDAY';
  
  public const DAY_TUESDAY = 'TUESDAY';
  
  public const DAY_WEDNESDAY = 'WEDNESDAY';
  
  public const DAY_THURSDAY = 'THURSDAY';
  
  public const DAY_FRIDAY = 'FRIDAY';
  
  public const DAY_SATURDAY = 'SATURDAY';
  
  public const DAY_SUNDAY = 'SUNDAY';
  
  public $day;
  protected $startTimeType = GoogleTypeTimeOfDay::class;
  protected $startTimeDataType = '';

  
  public function setDay($day)
  {
    $this->day = $day;
  }
  
  public function getDay()
  {
    return $this->day;
  }
  
  public function setStartTime(GoogleTypeTimeOfDay $startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(GoogleCloudApigeeV1MaintenanceUpdatePolicyMaintenanceWindow::class, 'Google_Service_Apigee_GoogleCloudApigeeV1MaintenanceUpdatePolicyMaintenanceWindow');

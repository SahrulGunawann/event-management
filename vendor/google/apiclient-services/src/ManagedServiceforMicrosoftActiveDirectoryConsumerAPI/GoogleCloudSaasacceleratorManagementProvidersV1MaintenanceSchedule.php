<?php


namespace Google\Service\ManagedServiceforMicrosoftActiveDirectoryConsumerAPI;

class GoogleCloudSaasacceleratorManagementProvidersV1MaintenanceSchedule extends \Google\Model
{
  
  public $canReschedule;
  
  public $endTime;
  
  public $rolloutManagementPolicy;
  
  public $scheduleDeadlineTime;
  
  public $startTime;

  
  public function setCanReschedule($canReschedule)
  {
    $this->canReschedule = $canReschedule;
  }
  
  public function getCanReschedule()
  {
    return $this->canReschedule;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setRolloutManagementPolicy($rolloutManagementPolicy)
  {
    $this->rolloutManagementPolicy = $rolloutManagementPolicy;
  }
  
  public function getRolloutManagementPolicy()
  {
    return $this->rolloutManagementPolicy;
  }
  
  public function setScheduleDeadlineTime($scheduleDeadlineTime)
  {
    $this->scheduleDeadlineTime = $scheduleDeadlineTime;
  }
  
  public function getScheduleDeadlineTime()
  {
    return $this->scheduleDeadlineTime;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(GoogleCloudSaasacceleratorManagementProvidersV1MaintenanceSchedule::class, 'Google_Service_ManagedServiceforMicrosoftActiveDirectoryConsumerAPI_GoogleCloudSaasacceleratorManagementProvidersV1MaintenanceSchedule');

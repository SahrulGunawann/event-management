<?php


namespace Google\Service\Compute;

class ResourcePolicyInstanceSchedulePolicy extends \Google\Model
{
  
  public $expirationTime;
  
  public $startTime;
  
  public $timeZone;
  protected $vmStartScheduleType = ResourcePolicyInstanceSchedulePolicySchedule::class;
  protected $vmStartScheduleDataType = '';
  protected $vmStopScheduleType = ResourcePolicyInstanceSchedulePolicySchedule::class;
  protected $vmStopScheduleDataType = '';

  
  public function setExpirationTime($expirationTime)
  {
    $this->expirationTime = $expirationTime;
  }
  
  public function getExpirationTime()
  {
    return $this->expirationTime;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
  
  public function setVmStartSchedule(ResourcePolicyInstanceSchedulePolicySchedule $vmStartSchedule)
  {
    $this->vmStartSchedule = $vmStartSchedule;
  }
  
  public function getVmStartSchedule()
  {
    return $this->vmStartSchedule;
  }
  
  public function setVmStopSchedule(ResourcePolicyInstanceSchedulePolicySchedule $vmStopSchedule)
  {
    $this->vmStopSchedule = $vmStopSchedule;
  }
  
  public function getVmStopSchedule()
  {
    return $this->vmStopSchedule;
  }
}


class_alias(ResourcePolicyInstanceSchedulePolicy::class, 'Google_Service_Compute_ResourcePolicyInstanceSchedulePolicy');

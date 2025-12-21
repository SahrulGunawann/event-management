<?php


namespace Google\Service\CCAIPlatform;

class WorkforceDemand extends \Google\Model
{
  
  public $employeeCount;
  protected $endTimeType = DateTime::class;
  protected $endTimeDataType = '';
  protected $startTimeType = DateTime::class;
  protected $startTimeDataType = '';

  
  public function setEmployeeCount($employeeCount)
  {
    $this->employeeCount = $employeeCount;
  }
  
  public function getEmployeeCount()
  {
    return $this->employeeCount;
  }
  
  public function setEndTime(DateTime $endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setStartTime(DateTime $startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(WorkforceDemand::class, 'Google_Service_CCAIPlatform_WorkforceDemand');

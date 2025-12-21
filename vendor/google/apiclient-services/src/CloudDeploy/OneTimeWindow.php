<?php


namespace Google\Service\CloudDeploy;

class OneTimeWindow extends \Google\Model
{
  protected $endDateType = Date::class;
  protected $endDateDataType = '';
  protected $endTimeType = TimeOfDay::class;
  protected $endTimeDataType = '';
  protected $startDateType = Date::class;
  protected $startDateDataType = '';
  protected $startTimeType = TimeOfDay::class;
  protected $startTimeDataType = '';

  
  public function setEndDate(Date $endDate)
  {
    $this->endDate = $endDate;
  }
  
  public function getEndDate()
  {
    return $this->endDate;
  }
  
  public function setEndTime(TimeOfDay $endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setStartDate(Date $startDate)
  {
    $this->startDate = $startDate;
  }
  
  public function getStartDate()
  {
    return $this->startDate;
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


class_alias(OneTimeWindow::class, 'Google_Service_CloudDeploy_OneTimeWindow');

<?php


namespace Google\Service\CCAIPlatform;

class PlanningHorizon extends \Google\Model
{
  protected $endTimeType = DateTime::class;
  protected $endTimeDataType = '';
  protected $startTimeType = DateTime::class;
  protected $startTimeDataType = '';

  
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


class_alias(PlanningHorizon::class, 'Google_Service_CCAIPlatform_PlanningHorizon');

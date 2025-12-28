<?php


namespace Google\Service\CloudTasks;

class Attempt extends \Google\Model
{
  
  public $dispatchTime;
  protected $responseStatusType = Status::class;
  protected $responseStatusDataType = '';
  
  public $responseTime;
  
  public $scheduleTime;

  
  public function setDispatchTime($dispatchTime)
  {
    $this->dispatchTime = $dispatchTime;
  }
  
  public function getDispatchTime()
  {
    return $this->dispatchTime;
  }
  
  public function setResponseStatus(Status $responseStatus)
  {
    $this->responseStatus = $responseStatus;
  }
  
  public function getResponseStatus()
  {
    return $this->responseStatus;
  }
  
  public function setResponseTime($responseTime)
  {
    $this->responseTime = $responseTime;
  }
  
  public function getResponseTime()
  {
    return $this->responseTime;
  }
  
  public function setScheduleTime($scheduleTime)
  {
    $this->scheduleTime = $scheduleTime;
  }
  
  public function getScheduleTime()
  {
    return $this->scheduleTime;
  }
}


class_alias(Attempt::class, 'Google_Service_CloudTasks_Attempt');

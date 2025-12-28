<?php


namespace Google\Service\BigQueryDataTransfer;

class ScheduleOptions extends \Google\Model
{
  
  public $disableAutoScheduling;
  
  public $endTime;
  
  public $startTime;

  
  public function setDisableAutoScheduling($disableAutoScheduling)
  {
    $this->disableAutoScheduling = $disableAutoScheduling;
  }
  
  public function getDisableAutoScheduling()
  {
    return $this->disableAutoScheduling;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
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


class_alias(ScheduleOptions::class, 'Google_Service_BigQueryDataTransfer_ScheduleOptions');

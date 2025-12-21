<?php


namespace Google\Service\Dataflow;

class StreamingStragglerInfo extends \Google\Model
{
  
  public $dataWatermarkLag;
  
  public $endTime;
  
  public $startTime;
  
  public $systemWatermarkLag;
  
  public $workerName;

  
  public function setDataWatermarkLag($dataWatermarkLag)
  {
    $this->dataWatermarkLag = $dataWatermarkLag;
  }
  
  public function getDataWatermarkLag()
  {
    return $this->dataWatermarkLag;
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
  
  public function setSystemWatermarkLag($systemWatermarkLag)
  {
    $this->systemWatermarkLag = $systemWatermarkLag;
  }
  
  public function getSystemWatermarkLag()
  {
    return $this->systemWatermarkLag;
  }
  
  public function setWorkerName($workerName)
  {
    $this->workerName = $workerName;
  }
  
  public function getWorkerName()
  {
    return $this->workerName;
  }
}


class_alias(StreamingStragglerInfo::class, 'Google_Service_Dataflow_StreamingStragglerInfo');

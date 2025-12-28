<?php


namespace Google\Service\Dataproc;

class ProcessSummary extends \Google\Model
{
  
  public $addTime;
  
  public $hostPort;
  
  public $isActive;
  
  public $processId;
  
  public $processLogs;
  
  public $removeTime;
  
  public $totalCores;

  
  public function setAddTime($addTime)
  {
    $this->addTime = $addTime;
  }
  
  public function getAddTime()
  {
    return $this->addTime;
  }
  
  public function setHostPort($hostPort)
  {
    $this->hostPort = $hostPort;
  }
  
  public function getHostPort()
  {
    return $this->hostPort;
  }
  
  public function setIsActive($isActive)
  {
    $this->isActive = $isActive;
  }
  
  public function getIsActive()
  {
    return $this->isActive;
  }
  
  public function setProcessId($processId)
  {
    $this->processId = $processId;
  }
  
  public function getProcessId()
  {
    return $this->processId;
  }
  
  public function setProcessLogs($processLogs)
  {
    $this->processLogs = $processLogs;
  }
  
  public function getProcessLogs()
  {
    return $this->processLogs;
  }
  
  public function setRemoveTime($removeTime)
  {
    $this->removeTime = $removeTime;
  }
  
  public function getRemoveTime()
  {
    return $this->removeTime;
  }
  
  public function setTotalCores($totalCores)
  {
    $this->totalCores = $totalCores;
  }
  
  public function getTotalCores()
  {
    return $this->totalCores;
  }
}


class_alias(ProcessSummary::class, 'Google_Service_Dataproc_ProcessSummary');

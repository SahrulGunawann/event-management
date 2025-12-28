<?php


namespace Google\Service\Dataflow;

class WorkerHealthReport extends \Google\Collection
{
  protected $collection_key = 'pods';
  
  public $msg;
  
  public $pods;
  
  public $reportInterval;
  
  public $vmBrokenCode;
  
  public $vmIsBroken;
  
  public $vmIsHealthy;
  
  public $vmStartupTime;

  
  public function setMsg($msg)
  {
    $this->msg = $msg;
  }
  
  public function getMsg()
  {
    return $this->msg;
  }
  
  public function setPods($pods)
  {
    $this->pods = $pods;
  }
  
  public function getPods()
  {
    return $this->pods;
  }
  
  public function setReportInterval($reportInterval)
  {
    $this->reportInterval = $reportInterval;
  }
  
  public function getReportInterval()
  {
    return $this->reportInterval;
  }
  
  public function setVmBrokenCode($vmBrokenCode)
  {
    $this->vmBrokenCode = $vmBrokenCode;
  }
  
  public function getVmBrokenCode()
  {
    return $this->vmBrokenCode;
  }
  
  public function setVmIsBroken($vmIsBroken)
  {
    $this->vmIsBroken = $vmIsBroken;
  }
  
  public function getVmIsBroken()
  {
    return $this->vmIsBroken;
  }
  
  public function setVmIsHealthy($vmIsHealthy)
  {
    $this->vmIsHealthy = $vmIsHealthy;
  }
  
  public function getVmIsHealthy()
  {
    return $this->vmIsHealthy;
  }
  
  public function setVmStartupTime($vmStartupTime)
  {
    $this->vmStartupTime = $vmStartupTime;
  }
  
  public function getVmStartupTime()
  {
    return $this->vmStartupTime;
  }
}


class_alias(WorkerHealthReport::class, 'Google_Service_Dataflow_WorkerHealthReport');

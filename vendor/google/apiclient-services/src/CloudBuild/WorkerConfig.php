<?php


namespace Google\Service\CloudBuild;

class WorkerConfig extends \Google\Model
{
  
  public $diskSizeGb;
  
  public $machineType;

  
  public function setDiskSizeGb($diskSizeGb)
  {
    $this->diskSizeGb = $diskSizeGb;
  }
  
  public function getDiskSizeGb()
  {
    return $this->diskSizeGb;
  }
  
  public function setMachineType($machineType)
  {
    $this->machineType = $machineType;
  }
  
  public function getMachineType()
  {
    return $this->machineType;
  }
}


class_alias(WorkerConfig::class, 'Google_Service_CloudBuild_WorkerConfig');

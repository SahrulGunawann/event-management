<?php


namespace Google\Service\Dataproc;

class InstanceSelectionResult extends \Google\Model
{
  
  public $machineType;
  
  public $vmCount;

  
  public function setMachineType($machineType)
  {
    $this->machineType = $machineType;
  }
  
  public function getMachineType()
  {
    return $this->machineType;
  }
  
  public function setVmCount($vmCount)
  {
    $this->vmCount = $vmCount;
  }
  
  public function getVmCount()
  {
    return $this->vmCount;
  }
}


class_alias(InstanceSelectionResult::class, 'Google_Service_Dataproc_InstanceSelectionResult');

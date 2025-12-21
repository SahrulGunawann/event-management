<?php


namespace Google\Service\Backupdr;

class ComputeInstanceDataSourceProperties extends \Google\Model
{
  
  public $description;
  
  public $machineType;
  
  public $name;
  
  public $totalDiskCount;
  
  public $totalDiskSizeGb;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setMachineType($machineType)
  {
    $this->machineType = $machineType;
  }
  
  public function getMachineType()
  {
    return $this->machineType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTotalDiskCount($totalDiskCount)
  {
    $this->totalDiskCount = $totalDiskCount;
  }
  
  public function getTotalDiskCount()
  {
    return $this->totalDiskCount;
  }
  
  public function setTotalDiskSizeGb($totalDiskSizeGb)
  {
    $this->totalDiskSizeGb = $totalDiskSizeGb;
  }
  
  public function getTotalDiskSizeGb()
  {
    return $this->totalDiskSizeGb;
  }
}


class_alias(ComputeInstanceDataSourceProperties::class, 'Google_Service_Backupdr_ComputeInstanceDataSourceProperties');

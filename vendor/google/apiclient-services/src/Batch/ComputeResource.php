<?php


namespace Google\Service\Batch;

class ComputeResource extends \Google\Model
{
  
  public $bootDiskMib;
  
  public $cpuMilli;
  
  public $memoryMib;

  
  public function setBootDiskMib($bootDiskMib)
  {
    $this->bootDiskMib = $bootDiskMib;
  }
  
  public function getBootDiskMib()
  {
    return $this->bootDiskMib;
  }
  
  public function setCpuMilli($cpuMilli)
  {
    $this->cpuMilli = $cpuMilli;
  }
  
  public function getCpuMilli()
  {
    return $this->cpuMilli;
  }
  
  public function setMemoryMib($memoryMib)
  {
    $this->memoryMib = $memoryMib;
  }
  
  public function getMemoryMib()
  {
    return $this->memoryMib;
  }
}


class_alias(ComputeResource::class, 'Google_Service_Batch_ComputeResource');

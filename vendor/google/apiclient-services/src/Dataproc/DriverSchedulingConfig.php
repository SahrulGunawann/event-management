<?php


namespace Google\Service\Dataproc;

class DriverSchedulingConfig extends \Google\Model
{
  
  public $memoryMb;
  
  public $vcores;

  
  public function setMemoryMb($memoryMb)
  {
    $this->memoryMb = $memoryMb;
  }
  
  public function getMemoryMb()
  {
    return $this->memoryMb;
  }
  
  public function setVcores($vcores)
  {
    $this->vcores = $vcores;
  }
  
  public function getVcores()
  {
    return $this->vcores;
  }
}


class_alias(DriverSchedulingConfig::class, 'Google_Service_Dataproc_DriverSchedulingConfig');

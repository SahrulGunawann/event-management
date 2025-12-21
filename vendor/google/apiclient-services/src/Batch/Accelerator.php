<?php


namespace Google\Service\Batch;

class Accelerator extends \Google\Model
{
  
  public $count;
  
  public $driverVersion;
  
  public $installGpuDrivers;
  
  public $type;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setDriverVersion($driverVersion)
  {
    $this->driverVersion = $driverVersion;
  }
  
  public function getDriverVersion()
  {
    return $this->driverVersion;
  }
  
  public function setInstallGpuDrivers($installGpuDrivers)
  {
    $this->installGpuDrivers = $installGpuDrivers;
  }
  
  public function getInstallGpuDrivers()
  {
    return $this->installGpuDrivers;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(Accelerator::class, 'Google_Service_Batch_Accelerator');

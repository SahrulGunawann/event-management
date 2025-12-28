<?php


namespace Google\Service\Dataproc;

class RddDataDistribution extends \Google\Model
{
  
  public $address;
  
  public $diskUsed;
  
  public $memoryRemaining;
  
  public $memoryUsed;
  
  public $offHeapMemoryRemaining;
  
  public $offHeapMemoryUsed;
  
  public $onHeapMemoryRemaining;
  
  public $onHeapMemoryUsed;

  
  public function setAddress($address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setDiskUsed($diskUsed)
  {
    $this->diskUsed = $diskUsed;
  }
  
  public function getDiskUsed()
  {
    return $this->diskUsed;
  }
  
  public function setMemoryRemaining($memoryRemaining)
  {
    $this->memoryRemaining = $memoryRemaining;
  }
  
  public function getMemoryRemaining()
  {
    return $this->memoryRemaining;
  }
  
  public function setMemoryUsed($memoryUsed)
  {
    $this->memoryUsed = $memoryUsed;
  }
  
  public function getMemoryUsed()
  {
    return $this->memoryUsed;
  }
  
  public function setOffHeapMemoryRemaining($offHeapMemoryRemaining)
  {
    $this->offHeapMemoryRemaining = $offHeapMemoryRemaining;
  }
  
  public function getOffHeapMemoryRemaining()
  {
    return $this->offHeapMemoryRemaining;
  }
  
  public function setOffHeapMemoryUsed($offHeapMemoryUsed)
  {
    $this->offHeapMemoryUsed = $offHeapMemoryUsed;
  }
  
  public function getOffHeapMemoryUsed()
  {
    return $this->offHeapMemoryUsed;
  }
  
  public function setOnHeapMemoryRemaining($onHeapMemoryRemaining)
  {
    $this->onHeapMemoryRemaining = $onHeapMemoryRemaining;
  }
  
  public function getOnHeapMemoryRemaining()
  {
    return $this->onHeapMemoryRemaining;
  }
  
  public function setOnHeapMemoryUsed($onHeapMemoryUsed)
  {
    $this->onHeapMemoryUsed = $onHeapMemoryUsed;
  }
  
  public function getOnHeapMemoryUsed()
  {
    return $this->onHeapMemoryUsed;
  }
}


class_alias(RddDataDistribution::class, 'Google_Service_Dataproc_RddDataDistribution');

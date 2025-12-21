<?php


namespace Google\Service\Dataproc;

class MemoryMetrics extends \Google\Model
{
  
  public $totalOffHeapStorageMemory;
  
  public $totalOnHeapStorageMemory;
  
  public $usedOffHeapStorageMemory;
  
  public $usedOnHeapStorageMemory;

  
  public function setTotalOffHeapStorageMemory($totalOffHeapStorageMemory)
  {
    $this->totalOffHeapStorageMemory = $totalOffHeapStorageMemory;
  }
  
  public function getTotalOffHeapStorageMemory()
  {
    return $this->totalOffHeapStorageMemory;
  }
  
  public function setTotalOnHeapStorageMemory($totalOnHeapStorageMemory)
  {
    $this->totalOnHeapStorageMemory = $totalOnHeapStorageMemory;
  }
  
  public function getTotalOnHeapStorageMemory()
  {
    return $this->totalOnHeapStorageMemory;
  }
  
  public function setUsedOffHeapStorageMemory($usedOffHeapStorageMemory)
  {
    $this->usedOffHeapStorageMemory = $usedOffHeapStorageMemory;
  }
  
  public function getUsedOffHeapStorageMemory()
  {
    return $this->usedOffHeapStorageMemory;
  }
  
  public function setUsedOnHeapStorageMemory($usedOnHeapStorageMemory)
  {
    $this->usedOnHeapStorageMemory = $usedOnHeapStorageMemory;
  }
  
  public function getUsedOnHeapStorageMemory()
  {
    return $this->usedOnHeapStorageMemory;
  }
}


class_alias(MemoryMetrics::class, 'Google_Service_Dataproc_MemoryMetrics');

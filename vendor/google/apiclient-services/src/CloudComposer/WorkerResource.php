<?php


namespace Google\Service\CloudComposer;

class WorkerResource extends \Google\Model
{
  
  public $cpu;
  
  public $maxCount;
  
  public $memoryGb;
  
  public $minCount;
  
  public $storageGb;

  
  public function setCpu($cpu)
  {
    $this->cpu = $cpu;
  }
  
  public function getCpu()
  {
    return $this->cpu;
  }
  
  public function setMaxCount($maxCount)
  {
    $this->maxCount = $maxCount;
  }
  
  public function getMaxCount()
  {
    return $this->maxCount;
  }
  
  public function setMemoryGb($memoryGb)
  {
    $this->memoryGb = $memoryGb;
  }
  
  public function getMemoryGb()
  {
    return $this->memoryGb;
  }
  
  public function setMinCount($minCount)
  {
    $this->minCount = $minCount;
  }
  
  public function getMinCount()
  {
    return $this->minCount;
  }
  
  public function setStorageGb($storageGb)
  {
    $this->storageGb = $storageGb;
  }
  
  public function getStorageGb()
  {
    return $this->storageGb;
  }
}


class_alias(WorkerResource::class, 'Google_Service_CloudComposer_WorkerResource');

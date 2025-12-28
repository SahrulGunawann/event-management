<?php


namespace Google\Service\CloudComposer;

class DagProcessorResource extends \Google\Model
{
  
  public $count;
  
  public $cpu;
  
  public $memoryGb;
  
  public $storageGb;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setCpu($cpu)
  {
    $this->cpu = $cpu;
  }
  
  public function getCpu()
  {
    return $this->cpu;
  }
  
  public function setMemoryGb($memoryGb)
  {
    $this->memoryGb = $memoryGb;
  }
  
  public function getMemoryGb()
  {
    return $this->memoryGb;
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


class_alias(DagProcessorResource::class, 'Google_Service_CloudComposer_DagProcessorResource');

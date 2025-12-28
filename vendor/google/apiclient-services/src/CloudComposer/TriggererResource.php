<?php


namespace Google\Service\CloudComposer;

class TriggererResource extends \Google\Model
{
  
  public $count;
  
  public $cpu;
  
  public $memoryGb;

  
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
}


class_alias(TriggererResource::class, 'Google_Service_CloudComposer_TriggererResource');

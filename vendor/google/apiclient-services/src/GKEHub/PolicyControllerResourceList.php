<?php


namespace Google\Service\GKEHub;

class PolicyControllerResourceList extends \Google\Model
{
  
  public $cpu;
  
  public $memory;

  
  public function setCpu($cpu)
  {
    $this->cpu = $cpu;
  }
  
  public function getCpu()
  {
    return $this->cpu;
  }
  
  public function setMemory($memory)
  {
    $this->memory = $memory;
  }
  
  public function getMemory()
  {
    return $this->memory;
  }
}


class_alias(PolicyControllerResourceList::class, 'Google_Service_GKEHub_PolicyControllerResourceList');

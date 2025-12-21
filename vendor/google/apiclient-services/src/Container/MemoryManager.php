<?php


namespace Google\Service\Container;

class MemoryManager extends \Google\Model
{
  
  public $policy;

  
  public function setPolicy($policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
  }
}


class_alias(MemoryManager::class, 'Google_Service_Container_MemoryManager');

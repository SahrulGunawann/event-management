<?php


namespace Google\Service\Connectors;

class LockConfig extends \Google\Model
{
  
  public $locked;
  
  public $reason;

  
  public function setLocked($locked)
  {
    $this->locked = $locked;
  }
  
  public function getLocked()
  {
    return $this->locked;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
}


class_alias(LockConfig::class, 'Google_Service_Connectors_LockConfig');

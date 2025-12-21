<?php


namespace Google\Service\Config;

class UnlockDeploymentRequest extends \Google\Model
{
  
  public $lockId;

  
  public function setLockId($lockId)
  {
    $this->lockId = $lockId;
  }
  
  public function getLockId()
  {
    return $this->lockId;
  }
}


class_alias(UnlockDeploymentRequest::class, 'Google_Service_Config_UnlockDeploymentRequest');

<?php


namespace Google\Service\Config;

class DeleteStatefileRequest extends \Google\Model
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


class_alias(DeleteStatefileRequest::class, 'Google_Service_Config_DeleteStatefileRequest');

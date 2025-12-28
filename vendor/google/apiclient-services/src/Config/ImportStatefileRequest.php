<?php


namespace Google\Service\Config;

class ImportStatefileRequest extends \Google\Model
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


class_alias(ImportStatefileRequest::class, 'Google_Service_Config_ImportStatefileRequest');

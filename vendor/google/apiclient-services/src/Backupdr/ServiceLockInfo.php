<?php


namespace Google\Service\Backupdr;

class ServiceLockInfo extends \Google\Model
{
  
  public $operation;

  
  public function setOperation($operation)
  {
    $this->operation = $operation;
  }
  
  public function getOperation()
  {
    return $this->operation;
  }
}


class_alias(ServiceLockInfo::class, 'Google_Service_Backupdr_ServiceLockInfo');

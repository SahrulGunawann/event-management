<?php


namespace Google\Service\AndroidManagement;

class RemoteLockEvent extends \Google\Model
{
  
  public $adminPackageName;
  
  public $adminUserId;
  
  public $targetUserId;

  
  public function setAdminPackageName($adminPackageName)
  {
    $this->adminPackageName = $adminPackageName;
  }
  
  public function getAdminPackageName()
  {
    return $this->adminPackageName;
  }
  
  public function setAdminUserId($adminUserId)
  {
    $this->adminUserId = $adminUserId;
  }
  
  public function getAdminUserId()
  {
    return $this->adminUserId;
  }
  
  public function setTargetUserId($targetUserId)
  {
    $this->targetUserId = $targetUserId;
  }
  
  public function getTargetUserId()
  {
    return $this->targetUserId;
  }
}


class_alias(RemoteLockEvent::class, 'Google_Service_AndroidManagement_RemoteLockEvent');

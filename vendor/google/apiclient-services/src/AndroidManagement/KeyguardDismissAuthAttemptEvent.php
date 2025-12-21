<?php


namespace Google\Service\AndroidManagement;

class KeyguardDismissAuthAttemptEvent extends \Google\Model
{
  
  public $strongAuthMethodUsed;
  
  public $success;

  
  public function setStrongAuthMethodUsed($strongAuthMethodUsed)
  {
    $this->strongAuthMethodUsed = $strongAuthMethodUsed;
  }
  
  public function getStrongAuthMethodUsed()
  {
    return $this->strongAuthMethodUsed;
  }
  
  public function setSuccess($success)
  {
    $this->success = $success;
  }
  
  public function getSuccess()
  {
    return $this->success;
  }
}


class_alias(KeyguardDismissAuthAttemptEvent::class, 'Google_Service_AndroidManagement_KeyguardDismissAuthAttemptEvent');

<?php


namespace Google\Service\AndroidManagement;

class KeyGeneratedEvent extends \Google\Model
{
  
  public $applicationUid;
  
  public $keyAlias;
  
  public $success;

  
  public function setApplicationUid($applicationUid)
  {
    $this->applicationUid = $applicationUid;
  }
  
  public function getApplicationUid()
  {
    return $this->applicationUid;
  }
  
  public function setKeyAlias($keyAlias)
  {
    $this->keyAlias = $keyAlias;
  }
  
  public function getKeyAlias()
  {
    return $this->keyAlias;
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


class_alias(KeyGeneratedEvent::class, 'Google_Service_AndroidManagement_KeyGeneratedEvent');

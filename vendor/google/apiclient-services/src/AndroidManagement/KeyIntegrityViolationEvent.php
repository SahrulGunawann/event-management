<?php


namespace Google\Service\AndroidManagement;

class KeyIntegrityViolationEvent extends \Google\Model
{
  
  public $applicationUid;
  
  public $keyAlias;

  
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
}


class_alias(KeyIntegrityViolationEvent::class, 'Google_Service_AndroidManagement_KeyIntegrityViolationEvent');

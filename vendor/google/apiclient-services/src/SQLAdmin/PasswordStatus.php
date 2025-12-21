<?php


namespace Google\Service\SQLAdmin;

class PasswordStatus extends \Google\Model
{
  
  public $locked;
  
  public $passwordExpirationTime;

  
  public function setLocked($locked)
  {
    $this->locked = $locked;
  }
  
  public function getLocked()
  {
    return $this->locked;
  }
  
  public function setPasswordExpirationTime($passwordExpirationTime)
  {
    $this->passwordExpirationTime = $passwordExpirationTime;
  }
  
  public function getPasswordExpirationTime()
  {
    return $this->passwordExpirationTime;
  }
}


class_alias(PasswordStatus::class, 'Google_Service_SQLAdmin_PasswordStatus');

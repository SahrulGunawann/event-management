<?php


namespace Google\Service\DatabaseMigrationService;

class UserPassword extends \Google\Model
{
  
  public $password;
  
  public $passwordSet;
  
  public $user;

  
  public function setPassword($password)
  {
    $this->password = $password;
  }
  
  public function getPassword()
  {
    return $this->password;
  }
  
  public function setPasswordSet($passwordSet)
  {
    $this->passwordSet = $passwordSet;
  }
  
  public function getPasswordSet()
  {
    return $this->passwordSet;
  }
  
  public function setUser($user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
}


class_alias(UserPassword::class, 'Google_Service_DatabaseMigrationService_UserPassword');

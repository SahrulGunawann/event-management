<?php


namespace Google\Service\CloudAlloyDBAdmin;

class UserPassword extends \Google\Model
{
  
  public $password;
  
  public $user;

  
  public function setPassword($password)
  {
    $this->password = $password;
  }
  
  public function getPassword()
  {
    return $this->password;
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


class_alias(UserPassword::class, 'Google_Service_CloudAlloyDBAdmin_UserPassword');

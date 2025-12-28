<?php


namespace Google\Service\VMwareEngine;

class Credentials extends \Google\Model
{
  
  public $password;
  
  public $username;

  
  public function setPassword($password)
  {
    $this->password = $password;
  }
  
  public function getPassword()
  {
    return $this->password;
  }
  
  public function setUsername($username)
  {
    $this->username = $username;
  }
  
  public function getUsername()
  {
    return $this->username;
  }
}


class_alias(Credentials::class, 'Google_Service_VMwareEngine_Credentials');

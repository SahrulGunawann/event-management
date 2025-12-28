<?php


namespace Google\Service\Monitoring;

class BasicAuthentication extends \Google\Model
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


class_alias(BasicAuthentication::class, 'Google_Service_Monitoring_BasicAuthentication');

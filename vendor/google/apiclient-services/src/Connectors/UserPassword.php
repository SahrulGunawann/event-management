<?php


namespace Google\Service\Connectors;

class UserPassword extends \Google\Model
{
  protected $passwordType = Secret::class;
  protected $passwordDataType = '';
  
  public $username;

  
  public function setPassword(Secret $password)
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


class_alias(UserPassword::class, 'Google_Service_Connectors_UserPassword');

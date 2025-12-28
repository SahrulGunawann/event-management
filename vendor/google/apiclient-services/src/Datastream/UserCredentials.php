<?php


namespace Google\Service\Datastream;

class UserCredentials extends \Google\Model
{
  
  public $password;
  
  public $secretManagerStoredPassword;
  
  public $secretManagerStoredSecurityToken;
  
  public $securityToken;
  
  public $username;

  
  public function setPassword($password)
  {
    $this->password = $password;
  }
  
  public function getPassword()
  {
    return $this->password;
  }
  
  public function setSecretManagerStoredPassword($secretManagerStoredPassword)
  {
    $this->secretManagerStoredPassword = $secretManagerStoredPassword;
  }
  
  public function getSecretManagerStoredPassword()
  {
    return $this->secretManagerStoredPassword;
  }
  
  public function setSecretManagerStoredSecurityToken($secretManagerStoredSecurityToken)
  {
    $this->secretManagerStoredSecurityToken = $secretManagerStoredSecurityToken;
  }
  
  public function getSecretManagerStoredSecurityToken()
  {
    return $this->secretManagerStoredSecurityToken;
  }
  
  public function setSecurityToken($securityToken)
  {
    $this->securityToken = $securityToken;
  }
  
  public function getSecurityToken()
  {
    return $this->securityToken;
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


class_alias(UserCredentials::class, 'Google_Service_Datastream_UserCredentials');

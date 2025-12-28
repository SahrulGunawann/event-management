<?php


namespace Google\Service\DeveloperConnect;

class UserCredential extends \Google\Model
{
  
  public $userTokenSecretVersion;
  
  public $username;

  
  public function setUserTokenSecretVersion($userTokenSecretVersion)
  {
    $this->userTokenSecretVersion = $userTokenSecretVersion;
  }
  
  public function getUserTokenSecretVersion()
  {
    return $this->userTokenSecretVersion;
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


class_alias(UserCredential::class, 'Google_Service_DeveloperConnect_UserCredential');

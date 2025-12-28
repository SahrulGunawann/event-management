<?php


namespace Google\Service\ArtifactRegistry;

class UsernamePasswordCredentials extends \Google\Model
{
  
  public $passwordSecretVersion;
  
  public $username;

  
  public function setPasswordSecretVersion($passwordSecretVersion)
  {
    $this->passwordSecretVersion = $passwordSecretVersion;
  }
  
  public function getPasswordSecretVersion()
  {
    return $this->passwordSecretVersion;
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


class_alias(UsernamePasswordCredentials::class, 'Google_Service_ArtifactRegistry_UsernamePasswordCredentials');

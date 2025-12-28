<?php


namespace Google\Service\DeveloperConnect;

class OAuthCredential extends \Google\Model
{
  
  public $oauthTokenSecretVersion;
  
  public $username;

  
  public function setOauthTokenSecretVersion($oauthTokenSecretVersion)
  {
    $this->oauthTokenSecretVersion = $oauthTokenSecretVersion;
  }
  
  public function getOauthTokenSecretVersion()
  {
    return $this->oauthTokenSecretVersion;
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


class_alias(OAuthCredential::class, 'Google_Service_DeveloperConnect_OAuthCredential');

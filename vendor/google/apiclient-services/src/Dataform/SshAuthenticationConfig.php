<?php


namespace Google\Service\Dataform;

class SshAuthenticationConfig extends \Google\Model
{
  
  public $hostPublicKey;
  
  public $userPrivateKeySecretVersion;

  
  public function setHostPublicKey($hostPublicKey)
  {
    $this->hostPublicKey = $hostPublicKey;
  }
  
  public function getHostPublicKey()
  {
    return $this->hostPublicKey;
  }
  
  public function setUserPrivateKeySecretVersion($userPrivateKeySecretVersion)
  {
    $this->userPrivateKeySecretVersion = $userPrivateKeySecretVersion;
  }
  
  public function getUserPrivateKeySecretVersion()
  {
    return $this->userPrivateKeySecretVersion;
  }
}


class_alias(SshAuthenticationConfig::class, 'Google_Service_Dataform_SshAuthenticationConfig');

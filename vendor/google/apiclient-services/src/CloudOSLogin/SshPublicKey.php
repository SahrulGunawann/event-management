<?php


namespace Google\Service\CloudOSLogin;

class SshPublicKey extends \Google\Model
{
  
  public $expirationTimeUsec;
  
  public $fingerprint;
  
  public $key;
  
  public $name;

  
  public function setExpirationTimeUsec($expirationTimeUsec)
  {
    $this->expirationTimeUsec = $expirationTimeUsec;
  }
  
  public function getExpirationTimeUsec()
  {
    return $this->expirationTimeUsec;
  }
  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(SshPublicKey::class, 'Google_Service_CloudOSLogin_SshPublicKey');

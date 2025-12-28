<?php


namespace Google\Service\Directory;

class UserSshPublicKey extends \Google\Model
{
  
  public $expirationTimeUsec;
  
  public $fingerprint;
  
  public $key;

  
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
}


class_alias(UserSshPublicKey::class, 'Google_Service_Directory_UserSshPublicKey');

<?php


namespace Google\Service\CloudOSLogin;

class SignSshPublicKeyResponse extends \Google\Model
{
  
  public $signedSshPublicKey;

  
  public function setSignedSshPublicKey($signedSshPublicKey)
  {
    $this->signedSshPublicKey = $signedSshPublicKey;
  }
  
  public function getSignedSshPublicKey()
  {
    return $this->signedSshPublicKey;
  }
}


class_alias(SignSshPublicKeyResponse::class, 'Google_Service_CloudOSLogin_SignSshPublicKeyResponse');

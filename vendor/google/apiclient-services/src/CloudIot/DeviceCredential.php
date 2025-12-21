<?php


namespace Google\Service\CloudIot;

class DeviceCredential extends \Google\Model
{
  
  public $expirationTime;
  protected $publicKeyType = PublicKeyCredential::class;
  protected $publicKeyDataType = '';

  
  public function setExpirationTime($expirationTime)
  {
    $this->expirationTime = $expirationTime;
  }
  
  public function getExpirationTime()
  {
    return $this->expirationTime;
  }
  
  public function setPublicKey(PublicKeyCredential $publicKey)
  {
    $this->publicKey = $publicKey;
  }
  
  public function getPublicKey()
  {
    return $this->publicKey;
  }
}


class_alias(DeviceCredential::class, 'Google_Service_CloudIot_DeviceCredential');

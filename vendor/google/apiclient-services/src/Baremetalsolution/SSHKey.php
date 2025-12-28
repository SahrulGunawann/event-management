<?php


namespace Google\Service\Baremetalsolution;

class SSHKey extends \Google\Model
{
  
  public $name;
  
  public $publicKey;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPublicKey($publicKey)
  {
    $this->publicKey = $publicKey;
  }
  
  public function getPublicKey()
  {
    return $this->publicKey;
  }
}


class_alias(SSHKey::class, 'Google_Service_Baremetalsolution_SSHKey');

<?php


namespace Google\Service\Walletobjects;

class AuthenticationKey extends \Google\Model
{
  
  public $id;
  
  public $publicKeyPem;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setPublicKeyPem($publicKeyPem)
  {
    $this->publicKeyPem = $publicKeyPem;
  }
  
  public function getPublicKeyPem()
  {
    return $this->publicKeyPem;
  }
}


class_alias(AuthenticationKey::class, 'Google_Service_Walletobjects_AuthenticationKey');

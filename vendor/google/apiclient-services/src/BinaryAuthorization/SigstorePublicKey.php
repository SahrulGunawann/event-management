<?php


namespace Google\Service\BinaryAuthorization;

class SigstorePublicKey extends \Google\Model
{
  
  public $publicKeyPem;

  
  public function setPublicKeyPem($publicKeyPem)
  {
    $this->publicKeyPem = $publicKeyPem;
  }
  
  public function getPublicKeyPem()
  {
    return $this->publicKeyPem;
  }
}


class_alias(SigstorePublicKey::class, 'Google_Service_BinaryAuthorization_SigstorePublicKey');

<?php


namespace Google\Service\BinaryAuthorization;

class Signature extends \Google\Model
{
  
  public $publicKeyId;
  
  public $signature;

  
  public function setPublicKeyId($publicKeyId)
  {
    $this->publicKeyId = $publicKeyId;
  }
  
  public function getPublicKeyId()
  {
    return $this->publicKeyId;
  }
  
  public function setSignature($signature)
  {
    $this->signature = $signature;
  }
  
  public function getSignature()
  {
    return $this->signature;
  }
}


class_alias(Signature::class, 'Google_Service_BinaryAuthorization_Signature');

<?php


namespace Google\Service\Iam;

class SignBlobResponse extends \Google\Model
{
  
  public $keyId;
  
  public $signature;

  
  public function setKeyId($keyId)
  {
    $this->keyId = $keyId;
  }
  
  public function getKeyId()
  {
    return $this->keyId;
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


class_alias(SignBlobResponse::class, 'Google_Service_Iam_SignBlobResponse');

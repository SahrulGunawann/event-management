<?php


namespace Google\Service\Iam;

class SignJwtResponse extends \Google\Model
{
  
  public $keyId;
  
  public $signedJwt;

  
  public function setKeyId($keyId)
  {
    $this->keyId = $keyId;
  }
  
  public function getKeyId()
  {
    return $this->keyId;
  }
  
  public function setSignedJwt($signedJwt)
  {
    $this->signedJwt = $signedJwt;
  }
  
  public function getSignedJwt()
  {
    return $this->signedJwt;
  }
}


class_alias(SignJwtResponse::class, 'Google_Service_Iam_SignJwtResponse');

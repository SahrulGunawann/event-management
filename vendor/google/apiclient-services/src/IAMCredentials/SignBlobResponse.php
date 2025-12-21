<?php


namespace Google\Service\IAMCredentials;

class SignBlobResponse extends \Google\Model
{
  
  public $keyId;
  
  public $signedBlob;

  
  public function setKeyId($keyId)
  {
    $this->keyId = $keyId;
  }
  
  public function getKeyId()
  {
    return $this->keyId;
  }
  
  public function setSignedBlob($signedBlob)
  {
    $this->signedBlob = $signedBlob;
  }
  
  public function getSignedBlob()
  {
    return $this->signedBlob;
  }
}


class_alias(SignBlobResponse::class, 'Google_Service_IAMCredentials_SignBlobResponse');

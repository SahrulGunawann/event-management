<?php


namespace Google\Service\Gmail;

class SignAndEncryptKeyPairs extends \Google\Model
{
  
  public $encryptionKeyPairId;
  
  public $signingKeyPairId;

  
  public function setEncryptionKeyPairId($encryptionKeyPairId)
  {
    $this->encryptionKeyPairId = $encryptionKeyPairId;
  }
  
  public function getEncryptionKeyPairId()
  {
    return $this->encryptionKeyPairId;
  }
  
  public function setSigningKeyPairId($signingKeyPairId)
  {
    $this->signingKeyPairId = $signingKeyPairId;
  }
  
  public function getSigningKeyPairId()
  {
    return $this->signingKeyPairId;
  }
}


class_alias(SignAndEncryptKeyPairs::class, 'Google_Service_Gmail_SignAndEncryptKeyPairs');

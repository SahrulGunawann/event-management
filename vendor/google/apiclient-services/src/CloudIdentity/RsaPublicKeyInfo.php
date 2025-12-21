<?php


namespace Google\Service\CloudIdentity;

class RsaPublicKeyInfo extends \Google\Model
{
  
  public $keySize;

  
  public function setKeySize($keySize)
  {
    $this->keySize = $keySize;
  }
  
  public function getKeySize()
  {
    return $this->keySize;
  }
}


class_alias(RsaPublicKeyInfo::class, 'Google_Service_CloudIdentity_RsaPublicKeyInfo');

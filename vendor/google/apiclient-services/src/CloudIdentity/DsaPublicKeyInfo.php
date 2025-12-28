<?php


namespace Google\Service\CloudIdentity;

class DsaPublicKeyInfo extends \Google\Model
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


class_alias(DsaPublicKeyInfo::class, 'Google_Service_CloudIdentity_DsaPublicKeyInfo');

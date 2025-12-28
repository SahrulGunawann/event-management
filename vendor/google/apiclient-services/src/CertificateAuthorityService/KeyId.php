<?php


namespace Google\Service\CertificateAuthorityService;

class KeyId extends \Google\Model
{
  
  public $keyId;

  
  public function setKeyId($keyId)
  {
    $this->keyId = $keyId;
  }
  
  public function getKeyId()
  {
    return $this->keyId;
  }
}


class_alias(KeyId::class, 'Google_Service_CertificateAuthorityService_KeyId');

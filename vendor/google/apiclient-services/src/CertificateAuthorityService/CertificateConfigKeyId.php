<?php


namespace Google\Service\CertificateAuthorityService;

class CertificateConfigKeyId extends \Google\Model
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


class_alias(CertificateConfigKeyId::class, 'Google_Service_CertificateAuthorityService_CertificateConfigKeyId');

<?php


namespace Google\Service\CertificateAuthorityService;

class EncryptionSpec extends \Google\Model
{
  
  public $cloudKmsKey;

  
  public function setCloudKmsKey($cloudKmsKey)
  {
    $this->cloudKmsKey = $cloudKmsKey;
  }
  
  public function getCloudKmsKey()
  {
    return $this->cloudKmsKey;
  }
}


class_alias(EncryptionSpec::class, 'Google_Service_CertificateAuthorityService_EncryptionSpec');

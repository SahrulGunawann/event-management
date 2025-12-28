<?php


namespace Google\Service\CertificateAuthorityService;

class CertificateFingerprint extends \Google\Model
{
  
  public $sha256Hash;

  
  public function setSha256Hash($sha256Hash)
  {
    $this->sha256Hash = $sha256Hash;
  }
  
  public function getSha256Hash()
  {
    return $this->sha256Hash;
  }
}


class_alias(CertificateFingerprint::class, 'Google_Service_CertificateAuthorityService_CertificateFingerprint');

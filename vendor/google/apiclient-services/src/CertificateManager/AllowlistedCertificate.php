<?php


namespace Google\Service\CertificateManager;

class AllowlistedCertificate extends \Google\Model
{
  
  public $pemCertificate;

  
  public function setPemCertificate($pemCertificate)
  {
    $this->pemCertificate = $pemCertificate;
  }
  
  public function getPemCertificate()
  {
    return $this->pemCertificate;
  }
}


class_alias(AllowlistedCertificate::class, 'Google_Service_CertificateManager_AllowlistedCertificate');

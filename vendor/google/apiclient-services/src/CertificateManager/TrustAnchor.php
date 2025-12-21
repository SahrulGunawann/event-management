<?php


namespace Google\Service\CertificateManager;

class TrustAnchor extends \Google\Model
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


class_alias(TrustAnchor::class, 'Google_Service_CertificateManager_TrustAnchor');

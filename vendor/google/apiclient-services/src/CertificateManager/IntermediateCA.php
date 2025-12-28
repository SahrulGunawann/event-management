<?php


namespace Google\Service\CertificateManager;

class IntermediateCA extends \Google\Model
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


class_alias(IntermediateCA::class, 'Google_Service_CertificateManager_IntermediateCA');

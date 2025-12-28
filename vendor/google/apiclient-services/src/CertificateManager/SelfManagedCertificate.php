<?php


namespace Google\Service\CertificateManager;

class SelfManagedCertificate extends \Google\Model
{
  
  public $pemCertificate;
  
  public $pemPrivateKey;

  
  public function setPemCertificate($pemCertificate)
  {
    $this->pemCertificate = $pemCertificate;
  }
  
  public function getPemCertificate()
  {
    return $this->pemCertificate;
  }
  
  public function setPemPrivateKey($pemPrivateKey)
  {
    $this->pemPrivateKey = $pemPrivateKey;
  }
  
  public function getPemPrivateKey()
  {
    return $this->pemPrivateKey;
  }
}


class_alias(SelfManagedCertificate::class, 'Google_Service_CertificateManager_SelfManagedCertificate');

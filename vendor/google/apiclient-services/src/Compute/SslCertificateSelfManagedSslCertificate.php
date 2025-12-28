<?php


namespace Google\Service\Compute;

class SslCertificateSelfManagedSslCertificate extends \Google\Model
{
  
  public $certificate;
  
  public $privateKey;

  
  public function setCertificate($certificate)
  {
    $this->certificate = $certificate;
  }
  
  public function getCertificate()
  {
    return $this->certificate;
  }
  
  public function setPrivateKey($privateKey)
  {
    $this->privateKey = $privateKey;
  }
  
  public function getPrivateKey()
  {
    return $this->privateKey;
  }
}


class_alias(SslCertificateSelfManagedSslCertificate::class, 'Google_Service_Compute_SslCertificateSelfManagedSslCertificate');

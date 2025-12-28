<?php


namespace Google\Service\Appengine;

class CertificateRawData extends \Google\Model
{
  
  public $privateKey;
  
  public $publicCertificate;

  
  public function setPrivateKey($privateKey)
  {
    $this->privateKey = $privateKey;
  }
  
  public function getPrivateKey()
  {
    return $this->privateKey;
  }
  
  public function setPublicCertificate($publicCertificate)
  {
    $this->publicCertificate = $publicCertificate;
  }
  
  public function getPublicCertificate()
  {
    return $this->publicCertificate;
  }
}


class_alias(CertificateRawData::class, 'Google_Service_Appengine_CertificateRawData');

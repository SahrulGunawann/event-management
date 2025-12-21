<?php


namespace Google\Service\Datastream;

class OracleSslConfig extends \Google\Model
{
  
  public $caCertificate;
  
  public $caCertificateSet;
  
  public $serverCertificateDistinguishedName;

  
  public function setCaCertificate($caCertificate)
  {
    $this->caCertificate = $caCertificate;
  }
  
  public function getCaCertificate()
  {
    return $this->caCertificate;
  }
  
  public function setCaCertificateSet($caCertificateSet)
  {
    $this->caCertificateSet = $caCertificateSet;
  }
  
  public function getCaCertificateSet()
  {
    return $this->caCertificateSet;
  }
  
  public function setServerCertificateDistinguishedName($serverCertificateDistinguishedName)
  {
    $this->serverCertificateDistinguishedName = $serverCertificateDistinguishedName;
  }
  
  public function getServerCertificateDistinguishedName()
  {
    return $this->serverCertificateDistinguishedName;
  }
}


class_alias(OracleSslConfig::class, 'Google_Service_Datastream_OracleSslConfig');

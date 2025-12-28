<?php


namespace Google\Service\Container;

class CertificateConfigPair extends \Google\Model
{
  protected $certType = CertificateConfig::class;
  protected $certDataType = '';
  protected $keyType = CertificateConfig::class;
  protected $keyDataType = '';

  
  public function setCert(CertificateConfig $cert)
  {
    $this->cert = $cert;
  }
  
  public function getCert()
  {
    return $this->cert;
  }
  
  public function setKey(CertificateConfig $key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
}


class_alias(CertificateConfigPair::class, 'Google_Service_Container_CertificateConfigPair');

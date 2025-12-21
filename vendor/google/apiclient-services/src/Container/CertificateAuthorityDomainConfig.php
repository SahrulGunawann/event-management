<?php


namespace Google\Service\Container;

class CertificateAuthorityDomainConfig extends \Google\Collection
{
  protected $collection_key = 'fqdns';
  
  public $fqdns;
  protected $gcpSecretManagerCertificateConfigType = GCPSecretManagerCertificateConfig::class;
  protected $gcpSecretManagerCertificateConfigDataType = '';

  
  public function setFqdns($fqdns)
  {
    $this->fqdns = $fqdns;
  }
  
  public function getFqdns()
  {
    return $this->fqdns;
  }
  
  public function setGcpSecretManagerCertificateConfig(GCPSecretManagerCertificateConfig $gcpSecretManagerCertificateConfig)
  {
    $this->gcpSecretManagerCertificateConfig = $gcpSecretManagerCertificateConfig;
  }
  
  public function getGcpSecretManagerCertificateConfig()
  {
    return $this->gcpSecretManagerCertificateConfig;
  }
}


class_alias(CertificateAuthorityDomainConfig::class, 'Google_Service_Container_CertificateAuthorityDomainConfig');

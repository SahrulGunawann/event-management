<?php


namespace Google\Service\Container;

class PrivateRegistryAccessConfig extends \Google\Collection
{
  protected $collection_key = 'certificateAuthorityDomainConfig';
  protected $certificateAuthorityDomainConfigType = CertificateAuthorityDomainConfig::class;
  protected $certificateAuthorityDomainConfigDataType = 'array';
  
  public $enabled;

  
  public function setCertificateAuthorityDomainConfig($certificateAuthorityDomainConfig)
  {
    $this->certificateAuthorityDomainConfig = $certificateAuthorityDomainConfig;
  }
  
  public function getCertificateAuthorityDomainConfig()
  {
    return $this->certificateAuthorityDomainConfig;
  }
  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
}


class_alias(PrivateRegistryAccessConfig::class, 'Google_Service_Container_PrivateRegistryAccessConfig');

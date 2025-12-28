<?php


namespace Google\Service\CertificateManager;

class CertificateAuthorityConfig extends \Google\Model
{
  protected $certificateAuthorityServiceConfigType = CertificateAuthorityServiceConfig::class;
  protected $certificateAuthorityServiceConfigDataType = '';

  
  public function setCertificateAuthorityServiceConfig(CertificateAuthorityServiceConfig $certificateAuthorityServiceConfig)
  {
    $this->certificateAuthorityServiceConfig = $certificateAuthorityServiceConfig;
  }
  
  public function getCertificateAuthorityServiceConfig()
  {
    return $this->certificateAuthorityServiceConfig;
  }
}


class_alias(CertificateAuthorityConfig::class, 'Google_Service_CertificateManager_CertificateAuthorityConfig');

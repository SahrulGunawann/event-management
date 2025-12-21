<?php


namespace Google\Service\Container;

class CertificateConfig extends \Google\Model
{
  
  public $gcpSecretManagerSecretUri;

  
  public function setGcpSecretManagerSecretUri($gcpSecretManagerSecretUri)
  {
    $this->gcpSecretManagerSecretUri = $gcpSecretManagerSecretUri;
  }
  
  public function getGcpSecretManagerSecretUri()
  {
    return $this->gcpSecretManagerSecretUri;
  }
}


class_alias(CertificateConfig::class, 'Google_Service_Container_CertificateConfig');

<?php


namespace Google\Service\Container;

class GCPSecretManagerCertificateConfig extends \Google\Model
{
  
  public $secretUri;

  
  public function setSecretUri($secretUri)
  {
    $this->secretUri = $secretUri;
  }
  
  public function getSecretUri()
  {
    return $this->secretUri;
  }
}


class_alias(GCPSecretManagerCertificateConfig::class, 'Google_Service_Container_GCPSecretManagerCertificateConfig');

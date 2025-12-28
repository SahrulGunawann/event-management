<?php


namespace Google\Service\NetworkSecurity;

class CertificateProviderInstance extends \Google\Model
{
  
  public $pluginInstance;

  
  public function setPluginInstance($pluginInstance)
  {
    $this->pluginInstance = $pluginInstance;
  }
  
  public function getPluginInstance()
  {
    return $this->pluginInstance;
  }
}


class_alias(CertificateProviderInstance::class, 'Google_Service_NetworkSecurity_CertificateProviderInstance');

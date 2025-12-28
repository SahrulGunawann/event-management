<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaProjectCustomerProvidedConfig extends \Google\Model
{
  protected $notebooklmConfigType = GoogleCloudDiscoveryengineV1betaProjectCustomerProvidedConfigNotebooklmConfig::class;
  protected $notebooklmConfigDataType = '';

  
  public function setNotebooklmConfig(GoogleCloudDiscoveryengineV1betaProjectCustomerProvidedConfigNotebooklmConfig $notebooklmConfig)
  {
    $this->notebooklmConfig = $notebooklmConfig;
  }
  
  public function getNotebooklmConfig()
  {
    return $this->notebooklmConfig;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaProjectCustomerProvidedConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaProjectCustomerProvidedConfig');

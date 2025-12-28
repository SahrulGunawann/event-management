<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ProjectCustomerProvidedConfig extends \Google\Model
{
  protected $notebooklmConfigType = GoogleCloudDiscoveryengineV1ProjectCustomerProvidedConfigNotebooklmConfig::class;
  protected $notebooklmConfigDataType = '';

  
  public function setNotebooklmConfig(GoogleCloudDiscoveryengineV1ProjectCustomerProvidedConfigNotebooklmConfig $notebooklmConfig)
  {
    $this->notebooklmConfig = $notebooklmConfig;
  }
  
  public function getNotebooklmConfig()
  {
    return $this->notebooklmConfig;
  }
}


class_alias(GoogleCloudDiscoveryengineV1ProjectCustomerProvidedConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ProjectCustomerProvidedConfig');

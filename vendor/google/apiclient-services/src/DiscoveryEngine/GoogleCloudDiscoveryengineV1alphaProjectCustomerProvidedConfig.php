<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaProjectCustomerProvidedConfig extends \Google\Model
{
  protected $notebooklmConfigType = GoogleCloudDiscoveryengineV1alphaProjectCustomerProvidedConfigNotebooklmConfig::class;
  protected $notebooklmConfigDataType = '';

  
  public function setNotebooklmConfig(GoogleCloudDiscoveryengineV1alphaProjectCustomerProvidedConfigNotebooklmConfig $notebooklmConfig)
  {
    $this->notebooklmConfig = $notebooklmConfig;
  }
  
  public function getNotebooklmConfig()
  {
    return $this->notebooklmConfig;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaProjectCustomerProvidedConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaProjectCustomerProvidedConfig');

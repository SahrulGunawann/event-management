<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaProjectCustomerProvidedConfigNotebooklmConfig extends \Google\Model
{
  protected $modelArmorConfigType = GoogleCloudDiscoveryengineV1alphaProjectCustomerProvidedConfigNotebooklmConfigModelArmorConfig::class;
  protected $modelArmorConfigDataType = '';
  
  public $optOutNotebookSharing;

  
  public function setModelArmorConfig(GoogleCloudDiscoveryengineV1alphaProjectCustomerProvidedConfigNotebooklmConfigModelArmorConfig $modelArmorConfig)
  {
    $this->modelArmorConfig = $modelArmorConfig;
  }
  
  public function getModelArmorConfig()
  {
    return $this->modelArmorConfig;
  }
  
  public function setOptOutNotebookSharing($optOutNotebookSharing)
  {
    $this->optOutNotebookSharing = $optOutNotebookSharing;
  }
  
  public function getOptOutNotebookSharing()
  {
    return $this->optOutNotebookSharing;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaProjectCustomerProvidedConfigNotebooklmConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaProjectCustomerProvidedConfigNotebooklmConfig');

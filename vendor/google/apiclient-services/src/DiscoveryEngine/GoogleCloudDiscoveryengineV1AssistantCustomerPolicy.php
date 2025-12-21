<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AssistantCustomerPolicy extends \Google\Collection
{
  protected $collection_key = 'bannedPhrases';
  protected $bannedPhrasesType = GoogleCloudDiscoveryengineV1AssistantCustomerPolicyBannedPhrase::class;
  protected $bannedPhrasesDataType = 'array';
  protected $modelArmorConfigType = GoogleCloudDiscoveryengineV1AssistantCustomerPolicyModelArmorConfig::class;
  protected $modelArmorConfigDataType = '';

  
  public function setBannedPhrases($bannedPhrases)
  {
    $this->bannedPhrases = $bannedPhrases;
  }
  
  public function getBannedPhrases()
  {
    return $this->bannedPhrases;
  }
  
  public function setModelArmorConfig(GoogleCloudDiscoveryengineV1AssistantCustomerPolicyModelArmorConfig $modelArmorConfig)
  {
    $this->modelArmorConfig = $modelArmorConfig;
  }
  
  public function getModelArmorConfig()
  {
    return $this->modelArmorConfig;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AssistantCustomerPolicy::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AssistantCustomerPolicy');

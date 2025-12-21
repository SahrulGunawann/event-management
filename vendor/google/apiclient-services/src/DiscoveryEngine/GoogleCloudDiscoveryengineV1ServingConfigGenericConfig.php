<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ServingConfigGenericConfig extends \Google\Model
{
  protected $contentSearchSpecType = GoogleCloudDiscoveryengineV1SearchRequestContentSearchSpec::class;
  protected $contentSearchSpecDataType = '';

  
  public function setContentSearchSpec(GoogleCloudDiscoveryengineV1SearchRequestContentSearchSpec $contentSearchSpec)
  {
    $this->contentSearchSpec = $contentSearchSpec;
  }
  
  public function getContentSearchSpec()
  {
    return $this->contentSearchSpec;
  }
}


class_alias(GoogleCloudDiscoveryengineV1ServingConfigGenericConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ServingConfigGenericConfig');

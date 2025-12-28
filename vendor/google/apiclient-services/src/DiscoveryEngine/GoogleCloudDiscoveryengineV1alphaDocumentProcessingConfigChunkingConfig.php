<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaDocumentProcessingConfigChunkingConfig extends \Google\Model
{
  protected $layoutBasedChunkingConfigType = GoogleCloudDiscoveryengineV1alphaDocumentProcessingConfigChunkingConfigLayoutBasedChunkingConfig::class;
  protected $layoutBasedChunkingConfigDataType = '';

  
  public function setLayoutBasedChunkingConfig(GoogleCloudDiscoveryengineV1alphaDocumentProcessingConfigChunkingConfigLayoutBasedChunkingConfig $layoutBasedChunkingConfig)
  {
    $this->layoutBasedChunkingConfig = $layoutBasedChunkingConfig;
  }
  
  public function getLayoutBasedChunkingConfig()
  {
    return $this->layoutBasedChunkingConfig;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaDocumentProcessingConfigChunkingConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaDocumentProcessingConfigChunkingConfig');

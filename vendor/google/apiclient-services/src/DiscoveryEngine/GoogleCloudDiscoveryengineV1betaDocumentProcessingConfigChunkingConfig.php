<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaDocumentProcessingConfigChunkingConfig extends \Google\Model
{
  protected $layoutBasedChunkingConfigType = GoogleCloudDiscoveryengineV1betaDocumentProcessingConfigChunkingConfigLayoutBasedChunkingConfig::class;
  protected $layoutBasedChunkingConfigDataType = '';

  
  public function setLayoutBasedChunkingConfig(GoogleCloudDiscoveryengineV1betaDocumentProcessingConfigChunkingConfigLayoutBasedChunkingConfig $layoutBasedChunkingConfig)
  {
    $this->layoutBasedChunkingConfig = $layoutBasedChunkingConfig;
  }
  
  public function getLayoutBasedChunkingConfig()
  {
    return $this->layoutBasedChunkingConfig;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaDocumentProcessingConfigChunkingConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaDocumentProcessingConfigChunkingConfig');

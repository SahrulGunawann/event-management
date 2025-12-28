<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1DocumentProcessingConfigChunkingConfig extends \Google\Model
{
  protected $layoutBasedChunkingConfigType = GoogleCloudDiscoveryengineV1DocumentProcessingConfigChunkingConfigLayoutBasedChunkingConfig::class;
  protected $layoutBasedChunkingConfigDataType = '';

  
  public function setLayoutBasedChunkingConfig(GoogleCloudDiscoveryengineV1DocumentProcessingConfigChunkingConfigLayoutBasedChunkingConfig $layoutBasedChunkingConfig)
  {
    $this->layoutBasedChunkingConfig = $layoutBasedChunkingConfig;
  }
  
  public function getLayoutBasedChunkingConfig()
  {
    return $this->layoutBasedChunkingConfig;
  }
}


class_alias(GoogleCloudDiscoveryengineV1DocumentProcessingConfigChunkingConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1DocumentProcessingConfigChunkingConfig');

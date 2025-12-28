<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaDocumentProcessingConfigChunkingConfigLayoutBasedChunkingConfig extends \Google\Model
{
  
  public $chunkSize;
  
  public $includeAncestorHeadings;

  
  public function setChunkSize($chunkSize)
  {
    $this->chunkSize = $chunkSize;
  }
  
  public function getChunkSize()
  {
    return $this->chunkSize;
  }
  
  public function setIncludeAncestorHeadings($includeAncestorHeadings)
  {
    $this->includeAncestorHeadings = $includeAncestorHeadings;
  }
  
  public function getIncludeAncestorHeadings()
  {
    return $this->includeAncestorHeadings;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaDocumentProcessingConfigChunkingConfigLayoutBasedChunkingConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaDocumentProcessingConfigChunkingConfigLayoutBasedChunkingConfig');

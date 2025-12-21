<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaDocumentProcessingConfig extends \Google\Model
{
  protected $chunkingConfigType = GoogleCloudDiscoveryengineV1betaDocumentProcessingConfigChunkingConfig::class;
  protected $chunkingConfigDataType = '';
  protected $defaultParsingConfigType = GoogleCloudDiscoveryengineV1betaDocumentProcessingConfigParsingConfig::class;
  protected $defaultParsingConfigDataType = '';
  
  public $name;
  protected $parsingConfigOverridesType = GoogleCloudDiscoveryengineV1betaDocumentProcessingConfigParsingConfig::class;
  protected $parsingConfigOverridesDataType = 'map';

  
  public function setChunkingConfig(GoogleCloudDiscoveryengineV1betaDocumentProcessingConfigChunkingConfig $chunkingConfig)
  {
    $this->chunkingConfig = $chunkingConfig;
  }
  
  public function getChunkingConfig()
  {
    return $this->chunkingConfig;
  }
  
  public function setDefaultParsingConfig(GoogleCloudDiscoveryengineV1betaDocumentProcessingConfigParsingConfig $defaultParsingConfig)
  {
    $this->defaultParsingConfig = $defaultParsingConfig;
  }
  
  public function getDefaultParsingConfig()
  {
    return $this->defaultParsingConfig;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParsingConfigOverrides($parsingConfigOverrides)
  {
    $this->parsingConfigOverrides = $parsingConfigOverrides;
  }
  
  public function getParsingConfigOverrides()
  {
    return $this->parsingConfigOverrides;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaDocumentProcessingConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaDocumentProcessingConfig');

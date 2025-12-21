<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaDocumentProcessingConfigParsingConfigOcrParsingConfig extends \Google\Collection
{
  protected $collection_key = 'enhancedDocumentElements';
  
  public $enhancedDocumentElements;
  
  public $useNativeText;

  
  public function setEnhancedDocumentElements($enhancedDocumentElements)
  {
    $this->enhancedDocumentElements = $enhancedDocumentElements;
  }
  
  public function getEnhancedDocumentElements()
  {
    return $this->enhancedDocumentElements;
  }
  
  public function setUseNativeText($useNativeText)
  {
    $this->useNativeText = $useNativeText;
  }
  
  public function getUseNativeText()
  {
    return $this->useNativeText;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaDocumentProcessingConfigParsingConfigOcrParsingConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaDocumentProcessingConfigParsingConfigOcrParsingConfig');

<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaOcrConfig extends \Google\Collection
{
  protected $collection_key = 'enhancedDocumentElements';
  
  public $enabled;
  
  public $enhancedDocumentElements;
  
  public $useNativeText;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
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


class_alias(GoogleCloudDiscoveryengineV1alphaOcrConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaOcrConfig');

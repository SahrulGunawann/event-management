<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaDocumentProcessingConfigParsingConfigLayoutParsingConfig extends \Google\Collection
{
  protected $collection_key = 'structuredContentTypes';
  
  public $enableGetProcessedDocument;
  
  public $enableImageAnnotation;
  
  public $enableLlmLayoutParsing;
  
  public $enableTableAnnotation;
  
  public $excludeHtmlClasses;
  
  public $excludeHtmlElements;
  
  public $excludeHtmlIds;
  
  public $structuredContentTypes;

  
  public function setEnableGetProcessedDocument($enableGetProcessedDocument)
  {
    $this->enableGetProcessedDocument = $enableGetProcessedDocument;
  }
  
  public function getEnableGetProcessedDocument()
  {
    return $this->enableGetProcessedDocument;
  }
  
  public function setEnableImageAnnotation($enableImageAnnotation)
  {
    $this->enableImageAnnotation = $enableImageAnnotation;
  }
  
  public function getEnableImageAnnotation()
  {
    return $this->enableImageAnnotation;
  }
  
  public function setEnableLlmLayoutParsing($enableLlmLayoutParsing)
  {
    $this->enableLlmLayoutParsing = $enableLlmLayoutParsing;
  }
  
  public function getEnableLlmLayoutParsing()
  {
    return $this->enableLlmLayoutParsing;
  }
  
  public function setEnableTableAnnotation($enableTableAnnotation)
  {
    $this->enableTableAnnotation = $enableTableAnnotation;
  }
  
  public function getEnableTableAnnotation()
  {
    return $this->enableTableAnnotation;
  }
  
  public function setExcludeHtmlClasses($excludeHtmlClasses)
  {
    $this->excludeHtmlClasses = $excludeHtmlClasses;
  }
  
  public function getExcludeHtmlClasses()
  {
    return $this->excludeHtmlClasses;
  }
  
  public function setExcludeHtmlElements($excludeHtmlElements)
  {
    $this->excludeHtmlElements = $excludeHtmlElements;
  }
  
  public function getExcludeHtmlElements()
  {
    return $this->excludeHtmlElements;
  }
  
  public function setExcludeHtmlIds($excludeHtmlIds)
  {
    $this->excludeHtmlIds = $excludeHtmlIds;
  }
  
  public function getExcludeHtmlIds()
  {
    return $this->excludeHtmlIds;
  }
  
  public function setStructuredContentTypes($structuredContentTypes)
  {
    $this->structuredContentTypes = $structuredContentTypes;
  }
  
  public function getStructuredContentTypes()
  {
    return $this->structuredContentTypes;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaDocumentProcessingConfigParsingConfigLayoutParsingConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaDocumentProcessingConfigParsingConfigLayoutParsingConfig');

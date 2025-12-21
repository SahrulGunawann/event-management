<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1ProcessOptions extends \Google\Model
{
  
  public $fromEnd;
  
  public $fromStart;
  protected $individualPageSelectorType = GoogleCloudDocumentaiV1ProcessOptionsIndividualPageSelector::class;
  protected $individualPageSelectorDataType = '';
  protected $layoutConfigType = GoogleCloudDocumentaiV1ProcessOptionsLayoutConfig::class;
  protected $layoutConfigDataType = '';
  protected $ocrConfigType = GoogleCloudDocumentaiV1OcrConfig::class;
  protected $ocrConfigDataType = '';
  protected $schemaOverrideType = GoogleCloudDocumentaiV1DocumentSchema::class;
  protected $schemaOverrideDataType = '';

  
  public function setFromEnd($fromEnd)
  {
    $this->fromEnd = $fromEnd;
  }
  
  public function getFromEnd()
  {
    return $this->fromEnd;
  }
  
  public function setFromStart($fromStart)
  {
    $this->fromStart = $fromStart;
  }
  
  public function getFromStart()
  {
    return $this->fromStart;
  }
  
  public function setIndividualPageSelector(GoogleCloudDocumentaiV1ProcessOptionsIndividualPageSelector $individualPageSelector)
  {
    $this->individualPageSelector = $individualPageSelector;
  }
  
  public function getIndividualPageSelector()
  {
    return $this->individualPageSelector;
  }
  
  public function setLayoutConfig(GoogleCloudDocumentaiV1ProcessOptionsLayoutConfig $layoutConfig)
  {
    $this->layoutConfig = $layoutConfig;
  }
  
  public function getLayoutConfig()
  {
    return $this->layoutConfig;
  }
  
  public function setOcrConfig(GoogleCloudDocumentaiV1OcrConfig $ocrConfig)
  {
    $this->ocrConfig = $ocrConfig;
  }
  
  public function getOcrConfig()
  {
    return $this->ocrConfig;
  }
  
  public function setSchemaOverride(GoogleCloudDocumentaiV1DocumentSchema $schemaOverride)
  {
    $this->schemaOverride = $schemaOverride;
  }
  
  public function getSchemaOverride()
  {
    return $this->schemaOverride;
  }
}


class_alias(GoogleCloudDocumentaiV1ProcessOptions::class, 'Google_Service_Document_GoogleCloudDocumentaiV1ProcessOptions');

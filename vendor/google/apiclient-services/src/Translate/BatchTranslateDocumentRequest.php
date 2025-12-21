<?php


namespace Google\Service\Translate;

class BatchTranslateDocumentRequest extends \Google\Collection
{
  protected $collection_key = 'targetLanguageCodes';
  
  public $customizedAttribution;
  
  public $enableRotationCorrection;
  
  public $enableShadowRemovalNativePdf;
  
  public $formatConversions;
  protected $glossariesType = TranslateTextGlossaryConfig::class;
  protected $glossariesDataType = 'map';
  protected $inputConfigsType = BatchDocumentInputConfig::class;
  protected $inputConfigsDataType = 'array';
  
  public $models;
  protected $outputConfigType = BatchDocumentOutputConfig::class;
  protected $outputConfigDataType = '';
  
  public $sourceLanguageCode;
  
  public $targetLanguageCodes;

  
  public function setCustomizedAttribution($customizedAttribution)
  {
    $this->customizedAttribution = $customizedAttribution;
  }
  
  public function getCustomizedAttribution()
  {
    return $this->customizedAttribution;
  }
  
  public function setEnableRotationCorrection($enableRotationCorrection)
  {
    $this->enableRotationCorrection = $enableRotationCorrection;
  }
  
  public function getEnableRotationCorrection()
  {
    return $this->enableRotationCorrection;
  }
  
  public function setEnableShadowRemovalNativePdf($enableShadowRemovalNativePdf)
  {
    $this->enableShadowRemovalNativePdf = $enableShadowRemovalNativePdf;
  }
  
  public function getEnableShadowRemovalNativePdf()
  {
    return $this->enableShadowRemovalNativePdf;
  }
  
  public function setFormatConversions($formatConversions)
  {
    $this->formatConversions = $formatConversions;
  }
  
  public function getFormatConversions()
  {
    return $this->formatConversions;
  }
  
  public function setGlossaries($glossaries)
  {
    $this->glossaries = $glossaries;
  }
  
  public function getGlossaries()
  {
    return $this->glossaries;
  }
  
  public function setInputConfigs($inputConfigs)
  {
    $this->inputConfigs = $inputConfigs;
  }
  
  public function getInputConfigs()
  {
    return $this->inputConfigs;
  }
  
  public function setModels($models)
  {
    $this->models = $models;
  }
  
  public function getModels()
  {
    return $this->models;
  }
  
  public function setOutputConfig(BatchDocumentOutputConfig $outputConfig)
  {
    $this->outputConfig = $outputConfig;
  }
  
  public function getOutputConfig()
  {
    return $this->outputConfig;
  }
  
  public function setSourceLanguageCode($sourceLanguageCode)
  {
    $this->sourceLanguageCode = $sourceLanguageCode;
  }
  
  public function getSourceLanguageCode()
  {
    return $this->sourceLanguageCode;
  }
  
  public function setTargetLanguageCodes($targetLanguageCodes)
  {
    $this->targetLanguageCodes = $targetLanguageCodes;
  }
  
  public function getTargetLanguageCodes()
  {
    return $this->targetLanguageCodes;
  }
}


class_alias(BatchTranslateDocumentRequest::class, 'Google_Service_Translate_BatchTranslateDocumentRequest');

<?php


namespace Google\Service\Translate;

class TranslateDocumentRequest extends \Google\Model
{
  
  public $customizedAttribution;
  protected $documentInputConfigType = DocumentInputConfig::class;
  protected $documentInputConfigDataType = '';
  protected $documentOutputConfigType = DocumentOutputConfig::class;
  protected $documentOutputConfigDataType = '';
  
  public $enableRotationCorrection;
  
  public $enableShadowRemovalNativePdf;
  protected $glossaryConfigType = TranslateTextGlossaryConfig::class;
  protected $glossaryConfigDataType = '';
  
  public $isTranslateNativePdfOnly;
  
  public $labels;
  
  public $model;
  
  public $sourceLanguageCode;
  
  public $targetLanguageCode;

  
  public function setCustomizedAttribution($customizedAttribution)
  {
    $this->customizedAttribution = $customizedAttribution;
  }
  
  public function getCustomizedAttribution()
  {
    return $this->customizedAttribution;
  }
  
  public function setDocumentInputConfig(DocumentInputConfig $documentInputConfig)
  {
    $this->documentInputConfig = $documentInputConfig;
  }
  
  public function getDocumentInputConfig()
  {
    return $this->documentInputConfig;
  }
  
  public function setDocumentOutputConfig(DocumentOutputConfig $documentOutputConfig)
  {
    $this->documentOutputConfig = $documentOutputConfig;
  }
  
  public function getDocumentOutputConfig()
  {
    return $this->documentOutputConfig;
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
  
  public function setGlossaryConfig(TranslateTextGlossaryConfig $glossaryConfig)
  {
    $this->glossaryConfig = $glossaryConfig;
  }
  
  public function getGlossaryConfig()
  {
    return $this->glossaryConfig;
  }
  
  public function setIsTranslateNativePdfOnly($isTranslateNativePdfOnly)
  {
    $this->isTranslateNativePdfOnly = $isTranslateNativePdfOnly;
  }
  
  public function getIsTranslateNativePdfOnly()
  {
    return $this->isTranslateNativePdfOnly;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
  
  public function setSourceLanguageCode($sourceLanguageCode)
  {
    $this->sourceLanguageCode = $sourceLanguageCode;
  }
  
  public function getSourceLanguageCode()
  {
    return $this->sourceLanguageCode;
  }
  
  public function setTargetLanguageCode($targetLanguageCode)
  {
    $this->targetLanguageCode = $targetLanguageCode;
  }
  
  public function getTargetLanguageCode()
  {
    return $this->targetLanguageCode;
  }
}


class_alias(TranslateDocumentRequest::class, 'Google_Service_Translate_TranslateDocumentRequest');

<?php


namespace Google\Service\Translate;

class TranslateTextRequest extends \Google\Collection
{
  protected $collection_key = 'contents';
  
  public $contents;
  protected $glossaryConfigType = TranslateTextGlossaryConfig::class;
  protected $glossaryConfigDataType = '';
  
  public $labels;
  
  public $mimeType;
  
  public $model;
  
  public $sourceLanguageCode;
  
  public $targetLanguageCode;
  protected $transliterationConfigType = TransliterationConfig::class;
  protected $transliterationConfigDataType = '';

  
  public function setContents($contents)
  {
    $this->contents = $contents;
  }
  
  public function getContents()
  {
    return $this->contents;
  }
  
  public function setGlossaryConfig(TranslateTextGlossaryConfig $glossaryConfig)
  {
    $this->glossaryConfig = $glossaryConfig;
  }
  
  public function getGlossaryConfig()
  {
    return $this->glossaryConfig;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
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
  
  public function setTransliterationConfig(TransliterationConfig $transliterationConfig)
  {
    $this->transliterationConfig = $transliterationConfig;
  }
  
  public function getTransliterationConfig()
  {
    return $this->transliterationConfig;
  }
}


class_alias(TranslateTextRequest::class, 'Google_Service_Translate_TranslateTextRequest');

<?php


namespace Google\Service\Translate;

class Translation extends \Google\Model
{
  
  public $detectedLanguageCode;
  protected $glossaryConfigType = TranslateTextGlossaryConfig::class;
  protected $glossaryConfigDataType = '';
  
  public $model;
  
  public $translatedText;

  
  public function setDetectedLanguageCode($detectedLanguageCode)
  {
    $this->detectedLanguageCode = $detectedLanguageCode;
  }
  
  public function getDetectedLanguageCode()
  {
    return $this->detectedLanguageCode;
  }
  
  public function setGlossaryConfig(TranslateTextGlossaryConfig $glossaryConfig)
  {
    $this->glossaryConfig = $glossaryConfig;
  }
  
  public function getGlossaryConfig()
  {
    return $this->glossaryConfig;
  }
  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
  
  public function setTranslatedText($translatedText)
  {
    $this->translatedText = $translatedText;
  }
  
  public function getTranslatedText()
  {
    return $this->translatedText;
  }
}


class_alias(Translation::class, 'Google_Service_Translate_Translation');

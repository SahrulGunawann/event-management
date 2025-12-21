<?php


namespace Google\Service\Translate;

class DetectedLanguage extends \Google\Model
{
  
  public $confidence;
  
  public $languageCode;

  
  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  
  public function getConfidence()
  {
    return $this->confidence;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
}


class_alias(DetectedLanguage::class, 'Google_Service_Translate_DetectedLanguage');

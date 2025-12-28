<?php


namespace Google\Service\Translate;

class Romanization extends \Google\Model
{
  
  public $detectedLanguageCode;
  
  public $romanizedText;

  
  public function setDetectedLanguageCode($detectedLanguageCode)
  {
    $this->detectedLanguageCode = $detectedLanguageCode;
  }
  
  public function getDetectedLanguageCode()
  {
    return $this->detectedLanguageCode;
  }
  
  public function setRomanizedText($romanizedText)
  {
    $this->romanizedText = $romanizedText;
  }
  
  public function getRomanizedText()
  {
    return $this->romanizedText;
  }
}


class_alias(Romanization::class, 'Google_Service_Translate_Romanization');

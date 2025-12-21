<?php


namespace Google\Service\Translate;

class AdaptiveMtTranslation extends \Google\Model
{
  
  public $translatedText;

  
  public function setTranslatedText($translatedText)
  {
    $this->translatedText = $translatedText;
  }
  
  public function getTranslatedText()
  {
    return $this->translatedText;
  }
}


class_alias(AdaptiveMtTranslation::class, 'Google_Service_Translate_AdaptiveMtTranslation');

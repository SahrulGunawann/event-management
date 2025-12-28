<?php


namespace Google\Service\Translate;

class GlossaryTerm extends \Google\Model
{
  
  public $languageCode;
  
  public $text;

  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(GlossaryTerm::class, 'Google_Service_Translate_GlossaryTerm');

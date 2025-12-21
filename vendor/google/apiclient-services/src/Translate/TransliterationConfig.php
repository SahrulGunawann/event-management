<?php


namespace Google\Service\Translate;

class TransliterationConfig extends \Google\Model
{
  
  public $enableTransliteration;

  
  public function setEnableTransliteration($enableTransliteration)
  {
    $this->enableTransliteration = $enableTransliteration;
  }
  
  public function getEnableTransliteration()
  {
    return $this->enableTransliteration;
  }
}


class_alias(TransliterationConfig::class, 'Google_Service_Translate_TransliterationConfig');

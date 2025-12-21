<?php


namespace Google\Service\Gmail;

class LanguageSettings extends \Google\Model
{
  
  public $displayLanguage;

  
  public function setDisplayLanguage($displayLanguage)
  {
    $this->displayLanguage = $displayLanguage;
  }
  
  public function getDisplayLanguage()
  {
    return $this->displayLanguage;
  }
}


class_alias(LanguageSettings::class, 'Google_Service_Gmail_LanguageSettings');

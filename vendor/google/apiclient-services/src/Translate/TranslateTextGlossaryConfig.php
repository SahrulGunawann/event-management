<?php


namespace Google\Service\Translate;

class TranslateTextGlossaryConfig extends \Google\Model
{
  
  public $contextualTranslationEnabled;
  
  public $glossary;
  
  public $ignoreCase;

  
  public function setContextualTranslationEnabled($contextualTranslationEnabled)
  {
    $this->contextualTranslationEnabled = $contextualTranslationEnabled;
  }
  
  public function getContextualTranslationEnabled()
  {
    return $this->contextualTranslationEnabled;
  }
  
  public function setGlossary($glossary)
  {
    $this->glossary = $glossary;
  }
  
  public function getGlossary()
  {
    return $this->glossary;
  }
  
  public function setIgnoreCase($ignoreCase)
  {
    $this->ignoreCase = $ignoreCase;
  }
  
  public function getIgnoreCase()
  {
    return $this->ignoreCase;
  }
}


class_alias(TranslateTextGlossaryConfig::class, 'Google_Service_Translate_TranslateTextGlossaryConfig');

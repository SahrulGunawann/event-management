<?php


namespace Google\Service\Translate;

class TranslateTextResponse extends \Google\Collection
{
  protected $collection_key = 'translations';
  protected $glossaryTranslationsType = Translation::class;
  protected $glossaryTranslationsDataType = 'array';
  protected $translationsType = Translation::class;
  protected $translationsDataType = 'array';

  
  public function setGlossaryTranslations($glossaryTranslations)
  {
    $this->glossaryTranslations = $glossaryTranslations;
  }
  
  public function getGlossaryTranslations()
  {
    return $this->glossaryTranslations;
  }
  
  public function setTranslations($translations)
  {
    $this->translations = $translations;
  }
  
  public function getTranslations()
  {
    return $this->translations;
  }
}


class_alias(TranslateTextResponse::class, 'Google_Service_Translate_TranslateTextResponse');

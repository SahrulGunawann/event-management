<?php


namespace Google\Service\Translate;

class AdaptiveMtTranslateResponse extends \Google\Collection
{
  protected $collection_key = 'translations';
  protected $glossaryTranslationsType = AdaptiveMtTranslation::class;
  protected $glossaryTranslationsDataType = 'array';
  
  public $languageCode;
  protected $translationsType = AdaptiveMtTranslation::class;
  protected $translationsDataType = 'array';

  
  public function setGlossaryTranslations($glossaryTranslations)
  {
    $this->glossaryTranslations = $glossaryTranslations;
  }
  
  public function getGlossaryTranslations()
  {
    return $this->glossaryTranslations;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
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


class_alias(AdaptiveMtTranslateResponse::class, 'Google_Service_Translate_AdaptiveMtTranslateResponse');

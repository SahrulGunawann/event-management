<?php


namespace Google\Service\Dfareporting;

class LanguageTargeting extends \Google\Collection
{
  protected $collection_key = 'languages';
  protected $languagesType = Language::class;
  protected $languagesDataType = 'array';

  
  public function setLanguages($languages)
  {
    $this->languages = $languages;
  }
  
  public function getLanguages()
  {
    return $this->languages;
  }
}


class_alias(LanguageTargeting::class, 'Google_Service_Dfareporting_LanguageTargeting');

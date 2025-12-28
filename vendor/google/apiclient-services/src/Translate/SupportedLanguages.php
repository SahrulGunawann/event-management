<?php


namespace Google\Service\Translate;

class SupportedLanguages extends \Google\Collection
{
  protected $collection_key = 'languages';
  protected $languagesType = SupportedLanguage::class;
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


class_alias(SupportedLanguages::class, 'Google_Service_Translate_SupportedLanguages');

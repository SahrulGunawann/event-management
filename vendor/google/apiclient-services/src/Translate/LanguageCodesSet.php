<?php


namespace Google\Service\Translate;

class LanguageCodesSet extends \Google\Collection
{
  protected $collection_key = 'languageCodes';
  
  public $languageCodes;

  
  public function setLanguageCodes($languageCodes)
  {
    $this->languageCodes = $languageCodes;
  }
  
  public function getLanguageCodes()
  {
    return $this->languageCodes;
  }
}


class_alias(LanguageCodesSet::class, 'Google_Service_Translate_LanguageCodesSet');

<?php


namespace Google\Service\Translate;

class DetectLanguageResponse extends \Google\Collection
{
  protected $collection_key = 'languages';
  protected $languagesType = DetectedLanguage::class;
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


class_alias(DetectLanguageResponse::class, 'Google_Service_Translate_DetectLanguageResponse');

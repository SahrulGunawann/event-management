<?php


namespace Google\Service\Dfareporting;

class LanguagesListResponse extends \Google\Collection
{
  protected $collection_key = 'languages';
  
  public $kind;
  protected $languagesType = Language::class;
  protected $languagesDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLanguages($languages)
  {
    $this->languages = $languages;
  }
  
  public function getLanguages()
  {
    return $this->languages;
  }
}


class_alias(LanguagesListResponse::class, 'Google_Service_Dfareporting_LanguagesListResponse');

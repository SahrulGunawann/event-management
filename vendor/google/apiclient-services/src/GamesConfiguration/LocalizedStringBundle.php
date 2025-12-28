<?php


namespace Google\Service\GamesConfiguration;

class LocalizedStringBundle extends \Google\Collection
{
  protected $collection_key = 'translations';
  
  public $kind;
  protected $translationsType = LocalizedString::class;
  protected $translationsDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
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


class_alias(LocalizedStringBundle::class, 'Google_Service_GamesConfiguration_LocalizedStringBundle');

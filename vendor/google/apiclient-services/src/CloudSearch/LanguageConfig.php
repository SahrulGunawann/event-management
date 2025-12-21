<?php


namespace Google\Service\CloudSearch;

class LanguageConfig extends \Google\Collection
{
  protected $collection_key = 'spokenLanguages';
  
  public $spokenLanguages;

  
  public function setSpokenLanguages($spokenLanguages)
  {
    $this->spokenLanguages = $spokenLanguages;
  }
  
  public function getSpokenLanguages()
  {
    return $this->spokenLanguages;
  }
}


class_alias(LanguageConfig::class, 'Google_Service_CloudSearch_LanguageConfig');

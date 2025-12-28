<?php


namespace Google\Service\YouTube;

class LocalizedProperty extends \Google\Collection
{
  protected $collection_key = 'localized';
  
  public $default;
  protected $defaultLanguageType = LanguageTag::class;
  protected $defaultLanguageDataType = '';
  protected $localizedType = LocalizedString::class;
  protected $localizedDataType = 'array';

  
  public function setDefault($default)
  {
    $this->default = $default;
  }
  
  public function getDefault()
  {
    return $this->default;
  }
  
  public function setDefaultLanguage(LanguageTag $defaultLanguage)
  {
    $this->defaultLanguage = $defaultLanguage;
  }
  
  public function getDefaultLanguage()
  {
    return $this->defaultLanguage;
  }
  
  public function setLocalized($localized)
  {
    $this->localized = $localized;
  }
  
  public function getLocalized()
  {
    return $this->localized;
  }
}


class_alias(LocalizedProperty::class, 'Google_Service_YouTube_LocalizedProperty');

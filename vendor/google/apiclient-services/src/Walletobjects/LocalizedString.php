<?php


namespace Google\Service\Walletobjects;

class LocalizedString extends \Google\Collection
{
  protected $collection_key = 'translatedValues';
  protected $defaultValueType = TranslatedString::class;
  protected $defaultValueDataType = '';
  
  public $kind;
  protected $translatedValuesType = TranslatedString::class;
  protected $translatedValuesDataType = 'array';

  
  public function setDefaultValue(TranslatedString $defaultValue)
  {
    $this->defaultValue = $defaultValue;
  }
  
  public function getDefaultValue()
  {
    return $this->defaultValue;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setTranslatedValues($translatedValues)
  {
    $this->translatedValues = $translatedValues;
  }
  
  public function getTranslatedValues()
  {
    return $this->translatedValues;
  }
}


class_alias(LocalizedString::class, 'Google_Service_Walletobjects_LocalizedString');

<?php


namespace Google\Service\Walletobjects;

class TranslatedString extends \Google\Model
{
  
  public $kind;
  
  public $language;
  
  public $value;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLanguage($language)
  {
    $this->language = $language;
  }
  
  public function getLanguage()
  {
    return $this->language;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(TranslatedString::class, 'Google_Service_Walletobjects_TranslatedString');

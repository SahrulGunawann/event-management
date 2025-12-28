<?php


namespace Google\Service\YouTube;

class LanguageTag extends \Google\Model
{
  
  public $value;

  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(LanguageTag::class, 'Google_Service_YouTube_LanguageTag');

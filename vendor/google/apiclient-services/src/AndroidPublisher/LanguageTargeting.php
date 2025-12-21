<?php


namespace Google\Service\AndroidPublisher;

class LanguageTargeting extends \Google\Collection
{
  protected $collection_key = 'value';
  
  public $alternatives;
  
  public $value;

  
  public function setAlternatives($alternatives)
  {
    $this->alternatives = $alternatives;
  }
  
  public function getAlternatives()
  {
    return $this->alternatives;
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


class_alias(LanguageTargeting::class, 'Google_Service_AndroidPublisher_LanguageTargeting');

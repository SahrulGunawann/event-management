<?php


namespace Google\Service\HangoutsChat;

class StringInputs extends \Google\Collection
{
  protected $collection_key = 'value';
  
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


class_alias(StringInputs::class, 'Google_Service_HangoutsChat_StringInputs');

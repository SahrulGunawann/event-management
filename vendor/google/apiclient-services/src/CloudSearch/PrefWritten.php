<?php


namespace Google\Service\CloudSearch;

class PrefWritten extends \Google\Model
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


class_alias(PrefWritten::class, 'Google_Service_CloudSearch_PrefWritten');

<?php


namespace Google\Service\FirebaseRules;

class ValueCount extends \Google\Model
{
  
  public $count;
  
  public $value;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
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


class_alias(ValueCount::class, 'Google_Service_FirebaseRules_ValueCount');

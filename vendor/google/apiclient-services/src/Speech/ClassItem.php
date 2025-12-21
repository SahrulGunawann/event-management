<?php


namespace Google\Service\Speech;

class ClassItem extends \Google\Model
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


class_alias(ClassItem::class, 'Google_Service_Speech_ClassItem');

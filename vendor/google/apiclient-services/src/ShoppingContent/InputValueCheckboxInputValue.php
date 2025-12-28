<?php


namespace Google\Service\ShoppingContent;

class InputValueCheckboxInputValue extends \Google\Model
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


class_alias(InputValueCheckboxInputValue::class, 'Google_Service_ShoppingContent_InputValueCheckboxInputValue');

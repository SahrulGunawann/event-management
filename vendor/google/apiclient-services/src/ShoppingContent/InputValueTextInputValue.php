<?php


namespace Google\Service\ShoppingContent;

class InputValueTextInputValue extends \Google\Model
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


class_alias(InputValueTextInputValue::class, 'Google_Service_ShoppingContent_InputValueTextInputValue');

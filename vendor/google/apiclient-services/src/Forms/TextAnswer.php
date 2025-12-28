<?php


namespace Google\Service\Forms;

class TextAnswer extends \Google\Model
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


class_alias(TextAnswer::class, 'Google_Service_Forms_TextAnswer');

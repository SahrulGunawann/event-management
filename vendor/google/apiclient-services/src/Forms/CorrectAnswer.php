<?php


namespace Google\Service\Forms;

class CorrectAnswer extends \Google\Model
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


class_alias(CorrectAnswer::class, 'Google_Service_Forms_CorrectAnswer');

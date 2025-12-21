<?php


namespace Google\Service\DataManager;

class ExperimentalField extends \Google\Model
{
  
  public $field;
  
  public $value;

  
  public function setField($field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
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


class_alias(ExperimentalField::class, 'Google_Service_DataManager_ExperimentalField');

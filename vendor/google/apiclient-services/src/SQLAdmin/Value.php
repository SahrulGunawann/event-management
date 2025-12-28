<?php


namespace Google\Service\SQLAdmin;

class Value extends \Google\Model
{
  
  public $nullValue;
  
  public $value;

  
  public function setNullValue($nullValue)
  {
    $this->nullValue = $nullValue;
  }
  
  public function getNullValue()
  {
    return $this->nullValue;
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


class_alias(Value::class, 'Google_Service_SQLAdmin_Value');

<?php


namespace Google\Service\CloudSearch;

class ValueFilter extends \Google\Model
{
  
  public $operatorName;
  protected $valueType = Value::class;
  protected $valueDataType = '';

  
  public function setOperatorName($operatorName)
  {
    $this->operatorName = $operatorName;
  }
  
  public function getOperatorName()
  {
    return $this->operatorName;
  }
  
  public function setValue(Value $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(ValueFilter::class, 'Google_Service_CloudSearch_ValueFilter');

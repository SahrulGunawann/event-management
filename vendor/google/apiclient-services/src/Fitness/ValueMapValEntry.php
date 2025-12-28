<?php


namespace Google\Service\Fitness;

class ValueMapValEntry extends \Google\Model
{
  
  public $key;
  protected $valueType = MapValue::class;
  protected $valueDataType = '';

  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setValue(MapValue $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(ValueMapValEntry::class, 'Google_Service_Fitness_ValueMapValEntry');

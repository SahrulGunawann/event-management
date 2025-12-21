<?php


namespace Google\Service\CloudSearch;

class Attribute extends \Google\Model
{
  
  public $name;
  protected $valueType = CaribouAttributeValue::class;
  protected $valueDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setValue(CaribouAttributeValue $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(Attribute::class, 'Google_Service_CloudSearch_Attribute');

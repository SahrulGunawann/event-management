<?php


namespace Google\Service\CloudBuild;

class Param extends \Google\Model
{
  
  public $name;
  protected $valueType = ParamValue::class;
  protected $valueDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setValue(ParamValue $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(Param::class, 'Google_Service_CloudBuild_Param');

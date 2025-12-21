<?php


namespace Google\Service\CloudBuild;

class PipelineResult extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_STRING = 'STRING';
  
  public const TYPE_ARRAY = 'ARRAY';
  
  public const TYPE_OBJECT = 'OBJECT';
  
  public $description;
  
  public $name;
  
  public $type;
  protected $valueType = ResultValue::class;
  protected $valueDataType = '';

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setValue(ResultValue $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(PipelineResult::class, 'Google_Service_CloudBuild_PipelineResult');

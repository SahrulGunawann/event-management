<?php


namespace Google\Service\CloudBuild;

class PipelineRunResult extends \Google\Model
{
  
  public $name;
  protected $valueType = ResultValue::class;
  protected $valueDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(PipelineRunResult::class, 'Google_Service_CloudBuild_PipelineRunResult');

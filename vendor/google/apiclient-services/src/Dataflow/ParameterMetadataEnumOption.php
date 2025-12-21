<?php


namespace Google\Service\Dataflow;

class ParameterMetadataEnumOption extends \Google\Model
{
  
  public $description;
  
  public $label;
  
  public $value;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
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


class_alias(ParameterMetadataEnumOption::class, 'Google_Service_Dataflow_ParameterMetadataEnumOption');

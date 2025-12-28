<?php


namespace Google\Service\CloudSearch;

class ResultDisplayField extends \Google\Model
{
  
  public $label;
  
  public $operatorName;
  protected $propertyType = NamedProperty::class;
  protected $propertyDataType = '';

  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  
  public function setOperatorName($operatorName)
  {
    $this->operatorName = $operatorName;
  }
  
  public function getOperatorName()
  {
    return $this->operatorName;
  }
  
  public function setProperty(NamedProperty $property)
  {
    $this->property = $property;
  }
  
  public function getProperty()
  {
    return $this->property;
  }
}


class_alias(ResultDisplayField::class, 'Google_Service_CloudSearch_ResultDisplayField');

<?php


namespace Google\Service\SaaSServiceManagement;

class UnitVariable extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_STRING = 'STRING';
  
  public const TYPE_INT = 'INT';
  
  public const TYPE_BOOL = 'BOOL';
  
  public $type;
  
  public $value;
  
  public $variable;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
  
  public function setVariable($variable)
  {
    $this->variable = $variable;
  }
  
  public function getVariable()
  {
    return $this->variable;
  }
}


class_alias(UnitVariable::class, 'Google_Service_SaaSServiceManagement_UnitVariable');

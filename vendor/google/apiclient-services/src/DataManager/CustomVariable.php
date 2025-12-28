<?php


namespace Google\Service\DataManager;

class CustomVariable extends \Google\Collection
{
  protected $collection_key = 'destinationReferences';
  
  public $destinationReferences;
  
  public $value;
  
  public $variable;

  
  public function setDestinationReferences($destinationReferences)
  {
    $this->destinationReferences = $destinationReferences;
  }
  
  public function getDestinationReferences()
  {
    return $this->destinationReferences;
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


class_alias(CustomVariable::class, 'Google_Service_DataManager_CustomVariable');

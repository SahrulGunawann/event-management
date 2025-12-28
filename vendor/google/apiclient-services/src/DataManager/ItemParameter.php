<?php


namespace Google\Service\DataManager;

class ItemParameter extends \Google\Model
{
  
  public $parameterName;
  
  public $value;

  
  public function setParameterName($parameterName)
  {
    $this->parameterName = $parameterName;
  }
  
  public function getParameterName()
  {
    return $this->parameterName;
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


class_alias(ItemParameter::class, 'Google_Service_DataManager_ItemParameter');

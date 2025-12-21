<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSTablesModelStructureModelParametersParameter extends \Google\Model
{
  
  public $floatValue;
  
  public $intValue;
  
  public $name;
  
  public $stringValue;

  public function setFloatValue($floatValue)
  {
    $this->floatValue = $floatValue;
  }
  public function getFloatValue()
  {
    return $this->floatValue;
  }
  
  public function setIntValue($intValue)
  {
    $this->intValue = $intValue;
  }
  
  public function getIntValue()
  {
    return $this->intValue;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStringValue($stringValue)
  {
    $this->stringValue = $stringValue;
  }
  
  public function getStringValue()
  {
    return $this->stringValue;
  }
}


class_alias(XPSTablesModelStructureModelParametersParameter::class, 'Google_Service_CloudNaturalLanguage_XPSTablesModelStructureModelParametersParameter');

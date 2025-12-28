<?php


namespace Google\Service\ShoppingContent;

class CloudExportAdditionalProperties extends \Google\Collection
{
  protected $collection_key = 'textValue';
  
  public $boolValue;
  
  public $floatValue;
  
  public $intValue;
  
  public $maxValue;
  
  public $minValue;
  
  public $propertyName;
  
  public $textValue;
  
  public $unitCode;

  
  public function setBoolValue($boolValue)
  {
    $this->boolValue = $boolValue;
  }
  
  public function getBoolValue()
  {
    return $this->boolValue;
  }
  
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
  
  public function setMaxValue($maxValue)
  {
    $this->maxValue = $maxValue;
  }
  
  public function getMaxValue()
  {
    return $this->maxValue;
  }
  
  public function setMinValue($minValue)
  {
    $this->minValue = $minValue;
  }
  
  public function getMinValue()
  {
    return $this->minValue;
  }
  
  public function setPropertyName($propertyName)
  {
    $this->propertyName = $propertyName;
  }
  
  public function getPropertyName()
  {
    return $this->propertyName;
  }
  
  public function setTextValue($textValue)
  {
    $this->textValue = $textValue;
  }
  
  public function getTextValue()
  {
    return $this->textValue;
  }
  
  public function setUnitCode($unitCode)
  {
    $this->unitCode = $unitCode;
  }
  
  public function getUnitCode()
  {
    return $this->unitCode;
  }
}


class_alias(CloudExportAdditionalProperties::class, 'Google_Service_ShoppingContent_CloudExportAdditionalProperties');

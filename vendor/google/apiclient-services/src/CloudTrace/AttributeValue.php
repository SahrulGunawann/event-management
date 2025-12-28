<?php


namespace Google\Service\CloudTrace;

class AttributeValue extends \Google\Model
{
  
  public $boolValue;
  
  public $intValue;
  protected $stringValueType = TruncatableString::class;
  protected $stringValueDataType = '';

  
  public function setBoolValue($boolValue)
  {
    $this->boolValue = $boolValue;
  }
  
  public function getBoolValue()
  {
    return $this->boolValue;
  }
  
  public function setIntValue($intValue)
  {
    $this->intValue = $intValue;
  }
  
  public function getIntValue()
  {
    return $this->intValue;
  }
  
  public function setStringValue(TruncatableString $stringValue)
  {
    $this->stringValue = $stringValue;
  }
  
  public function getStringValue()
  {
    return $this->stringValue;
  }
}


class_alias(AttributeValue::class, 'Google_Service_CloudTrace_AttributeValue');

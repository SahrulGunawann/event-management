<?php


namespace Google\Service\CloudSearch;

class CaribouAttributeValue extends \Google\Model
{
  
  public $booleanValue;
  
  public $intValue;
  
  public $longValue;
  
  public $rawByteValue;
  
  public $stringValue;

  
  public function setBooleanValue($booleanValue)
  {
    $this->booleanValue = $booleanValue;
  }
  
  public function getBooleanValue()
  {
    return $this->booleanValue;
  }
  
  public function setIntValue($intValue)
  {
    $this->intValue = $intValue;
  }
  
  public function getIntValue()
  {
    return $this->intValue;
  }
  
  public function setLongValue($longValue)
  {
    $this->longValue = $longValue;
  }
  
  public function getLongValue()
  {
    return $this->longValue;
  }
  
  public function setRawByteValue($rawByteValue)
  {
    $this->rawByteValue = $rawByteValue;
  }
  
  public function getRawByteValue()
  {
    return $this->rawByteValue;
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


class_alias(CaribouAttributeValue::class, 'Google_Service_CloudSearch_CaribouAttributeValue');

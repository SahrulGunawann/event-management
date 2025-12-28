<?php


namespace Google\Service\CloudSearch;

class Value extends \Google\Model
{
  
  public $booleanValue;
  protected $dateValueType = Date::class;
  protected $dateValueDataType = '';
  public $doubleValue;
  
  public $integerValue;
  
  public $stringValue;
  
  public $timestampValue;

  
  public function setBooleanValue($booleanValue)
  {
    $this->booleanValue = $booleanValue;
  }
  
  public function getBooleanValue()
  {
    return $this->booleanValue;
  }
  
  public function setDateValue(Date $dateValue)
  {
    $this->dateValue = $dateValue;
  }
  
  public function getDateValue()
  {
    return $this->dateValue;
  }
  public function setDoubleValue($doubleValue)
  {
    $this->doubleValue = $doubleValue;
  }
  public function getDoubleValue()
  {
    return $this->doubleValue;
  }
  
  public function setIntegerValue($integerValue)
  {
    $this->integerValue = $integerValue;
  }
  
  public function getIntegerValue()
  {
    return $this->integerValue;
  }
  
  public function setStringValue($stringValue)
  {
    $this->stringValue = $stringValue;
  }
  
  public function getStringValue()
  {
    return $this->stringValue;
  }
  
  public function setTimestampValue($timestampValue)
  {
    $this->timestampValue = $timestampValue;
  }
  
  public function getTimestampValue()
  {
    return $this->timestampValue;
  }
}


class_alias(Value::class, 'Google_Service_CloudSearch_Value');

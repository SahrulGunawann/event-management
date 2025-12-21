<?php


namespace Google\Service\AdExchangeBuyerII;

class TargetingValue extends \Google\Model
{
  protected $creativeSizeValueType = CreativeSize::class;
  protected $creativeSizeValueDataType = '';
  protected $dayPartTargetingValueType = DayPartTargeting::class;
  protected $dayPartTargetingValueDataType = '';
  
  public $longValue;
  
  public $stringValue;

  
  public function setCreativeSizeValue(CreativeSize $creativeSizeValue)
  {
    $this->creativeSizeValue = $creativeSizeValue;
  }
  
  public function getCreativeSizeValue()
  {
    return $this->creativeSizeValue;
  }
  
  public function setDayPartTargetingValue(DayPartTargeting $dayPartTargetingValue)
  {
    $this->dayPartTargetingValue = $dayPartTargetingValue;
  }
  
  public function getDayPartTargetingValue()
  {
    return $this->dayPartTargetingValue;
  }
  
  public function setLongValue($longValue)
  {
    $this->longValue = $longValue;
  }
  
  public function getLongValue()
  {
    return $this->longValue;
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


class_alias(TargetingValue::class, 'Google_Service_AdExchangeBuyerII_TargetingValue');

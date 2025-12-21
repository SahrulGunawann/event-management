<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1Value extends \Google\Model
{
  
  public $booleanValue;
  protected $datetimeValueType = GoogleTypeDateTime::class;
  protected $datetimeValueDataType = '';
  protected $enumValueType = GoogleCloudContentwarehouseV1EnumValue::class;
  protected $enumValueDataType = '';
  
  public $floatValue;
  
  public $intValue;
  
  public $stringValue;
  protected $timestampValueType = GoogleCloudContentwarehouseV1TimestampValue::class;
  protected $timestampValueDataType = '';

  
  public function setBooleanValue($booleanValue)
  {
    $this->booleanValue = $booleanValue;
  }
  
  public function getBooleanValue()
  {
    return $this->booleanValue;
  }
  
  public function setDatetimeValue(GoogleTypeDateTime $datetimeValue)
  {
    $this->datetimeValue = $datetimeValue;
  }
  
  public function getDatetimeValue()
  {
    return $this->datetimeValue;
  }
  
  public function setEnumValue(GoogleCloudContentwarehouseV1EnumValue $enumValue)
  {
    $this->enumValue = $enumValue;
  }
  
  public function getEnumValue()
  {
    return $this->enumValue;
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
  
  public function setStringValue($stringValue)
  {
    $this->stringValue = $stringValue;
  }
  
  public function getStringValue()
  {
    return $this->stringValue;
  }
  
  public function setTimestampValue(GoogleCloudContentwarehouseV1TimestampValue $timestampValue)
  {
    $this->timestampValue = $timestampValue;
  }
  
  public function getTimestampValue()
  {
    return $this->timestampValue;
  }
}


class_alias(GoogleCloudContentwarehouseV1Value::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1Value');

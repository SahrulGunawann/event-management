<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1AtomicValue extends \Google\Model
{
  
  public $booleanValue;
  
  public $byteValue;
  
  public $bytesValue;
  protected $datetimeValueType = GoogleTypeDateTime::class;
  protected $datetimeValueDataType = '';
  protected $decimalValueType = GoogleTypeDecimal::class;
  protected $decimalValueDataType = '';
  public $doubleValue;
  
  public $floatValue;
  
  public $int16Value;
  
  public $int32Value;
  
  public $int64Value;
  
  public $stringValue;

  
  public function setBooleanValue($booleanValue)
  {
    $this->booleanValue = $booleanValue;
  }
  
  public function getBooleanValue()
  {
    return $this->booleanValue;
  }
  
  public function setByteValue($byteValue)
  {
    $this->byteValue = $byteValue;
  }
  
  public function getByteValue()
  {
    return $this->byteValue;
  }
  
  public function setBytesValue($bytesValue)
  {
    $this->bytesValue = $bytesValue;
  }
  
  public function getBytesValue()
  {
    return $this->bytesValue;
  }
  
  public function setDatetimeValue(GoogleTypeDateTime $datetimeValue)
  {
    $this->datetimeValue = $datetimeValue;
  }
  
  public function getDatetimeValue()
  {
    return $this->datetimeValue;
  }
  
  public function setDecimalValue(GoogleTypeDecimal $decimalValue)
  {
    $this->decimalValue = $decimalValue;
  }
  
  public function getDecimalValue()
  {
    return $this->decimalValue;
  }
  public function setDoubleValue($doubleValue)
  {
    $this->doubleValue = $doubleValue;
  }
  public function getDoubleValue()
  {
    return $this->doubleValue;
  }
  
  public function setFloatValue($floatValue)
  {
    $this->floatValue = $floatValue;
  }
  
  public function getFloatValue()
  {
    return $this->floatValue;
  }
  
  public function setInt16Value($int16Value)
  {
    $this->int16Value = $int16Value;
  }
  
  public function getInt16Value()
  {
    return $this->int16Value;
  }
  
  public function setInt32Value($int32Value)
  {
    $this->int32Value = $int32Value;
  }
  
  public function getInt32Value()
  {
    return $this->int32Value;
  }
  
  public function setInt64Value($int64Value)
  {
    $this->int64Value = $int64Value;
  }
  
  public function getInt64Value()
  {
    return $this->int64Value;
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


class_alias(GoogleCloudDatapipelinesV1AtomicValue::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1AtomicValue');

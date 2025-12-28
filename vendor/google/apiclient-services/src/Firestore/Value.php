<?php


namespace Google\Service\Firestore;

class Value extends \Google\Model
{
  
  public const NULL_VALUE_NULL_VALUE = 'NULL_VALUE';
  protected $arrayValueType = ArrayValue::class;
  protected $arrayValueDataType = '';
  
  public $booleanValue;
  
  public $bytesValue;
  
  public $doubleValue;
  protected $geoPointValueType = LatLng::class;
  protected $geoPointValueDataType = '';
  
  public $integerValue;
  protected $mapValueType = MapValue::class;
  protected $mapValueDataType = '';
  
  public $nullValue;
  
  public $referenceValue;
  
  public $stringValue;
  
  public $timestampValue;

  
  public function setArrayValue(ArrayValue $arrayValue)
  {
    $this->arrayValue = $arrayValue;
  }
  
  public function getArrayValue()
  {
    return $this->arrayValue;
  }
  
  public function setBooleanValue($booleanValue)
  {
    $this->booleanValue = $booleanValue;
  }
  
  public function getBooleanValue()
  {
    return $this->booleanValue;
  }
  
  public function setBytesValue($bytesValue)
  {
    $this->bytesValue = $bytesValue;
  }
  
  public function getBytesValue()
  {
    return $this->bytesValue;
  }
  public function setDoubleValue($doubleValue)
  {
    $this->doubleValue = $doubleValue;
  }
  public function getDoubleValue()
  {
    return $this->doubleValue;
  }
  
  public function setGeoPointValue(LatLng $geoPointValue)
  {
    $this->geoPointValue = $geoPointValue;
  }
  
  public function getGeoPointValue()
  {
    return $this->geoPointValue;
  }
  
  public function setIntegerValue($integerValue)
  {
    $this->integerValue = $integerValue;
  }
  
  public function getIntegerValue()
  {
    return $this->integerValue;
  }
  
  public function setMapValue(MapValue $mapValue)
  {
    $this->mapValue = $mapValue;
  }
  
  public function getMapValue()
  {
    return $this->mapValue;
  }
  
  public function setNullValue($nullValue)
  {
    $this->nullValue = $nullValue;
  }
  
  public function getNullValue()
  {
    return $this->nullValue;
  }
  
  public function setReferenceValue($referenceValue)
  {
    $this->referenceValue = $referenceValue;
  }
  
  public function getReferenceValue()
  {
    return $this->referenceValue;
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


class_alias(Value::class, 'Google_Service_Firestore_Value');

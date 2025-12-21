<?php


namespace Google\Service\Datastore;

class Value extends \Google\Model
{
  
  public const NULL_VALUE_NULL_VALUE = 'NULL_VALUE';
  protected $arrayValueType = ArrayValue::class;
  protected $arrayValueDataType = '';
  
  public $blobValue;
  
  public $booleanValue;
  
  public $doubleValue;
  protected $entityValueType = Entity::class;
  protected $entityValueDataType = '';
  
  public $excludeFromIndexes;
  protected $geoPointValueType = LatLng::class;
  protected $geoPointValueDataType = '';
  
  public $integerValue;
  protected $keyValueType = Key::class;
  protected $keyValueDataType = '';
  
  public $meaning;
  
  public $nullValue;
  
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
  
  public function setBlobValue($blobValue)
  {
    $this->blobValue = $blobValue;
  }
  
  public function getBlobValue()
  {
    return $this->blobValue;
  }
  
  public function setBooleanValue($booleanValue)
  {
    $this->booleanValue = $booleanValue;
  }
  
  public function getBooleanValue()
  {
    return $this->booleanValue;
  }
  public function setDoubleValue($doubleValue)
  {
    $this->doubleValue = $doubleValue;
  }
  public function getDoubleValue()
  {
    return $this->doubleValue;
  }
  
  public function setEntityValue(Entity $entityValue)
  {
    $this->entityValue = $entityValue;
  }
  
  public function getEntityValue()
  {
    return $this->entityValue;
  }
  
  public function setExcludeFromIndexes($excludeFromIndexes)
  {
    $this->excludeFromIndexes = $excludeFromIndexes;
  }
  
  public function getExcludeFromIndexes()
  {
    return $this->excludeFromIndexes;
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
  
  public function setKeyValue(Key $keyValue)
  {
    $this->keyValue = $keyValue;
  }
  
  public function getKeyValue()
  {
    return $this->keyValue;
  }
  
  public function setMeaning($meaning)
  {
    $this->meaning = $meaning;
  }
  
  public function getMeaning()
  {
    return $this->meaning;
  }
  
  public function setNullValue($nullValue)
  {
    $this->nullValue = $nullValue;
  }
  
  public function getNullValue()
  {
    return $this->nullValue;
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


class_alias(Value::class, 'Google_Service_Datastore_Value');

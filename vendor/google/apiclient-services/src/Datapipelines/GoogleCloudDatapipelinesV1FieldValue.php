<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1FieldValue extends \Google\Model
{
  protected $arrayValueType = GoogleCloudDatapipelinesV1ArrayValue::class;
  protected $arrayValueDataType = '';
  protected $atomicValueType = GoogleCloudDatapipelinesV1AtomicValue::class;
  protected $atomicValueDataType = '';
  protected $enumValueType = GoogleCloudDatapipelinesV1EnumerationValue::class;
  protected $enumValueDataType = '';
  protected $fixedBytesValueType = GoogleCloudDatapipelinesV1FixedBytesValue::class;
  protected $fixedBytesValueDataType = '';
  protected $iterableValueType = GoogleCloudDatapipelinesV1IterableValue::class;
  protected $iterableValueDataType = '';
  protected $mapValueType = GoogleCloudDatapipelinesV1MapValue::class;
  protected $mapValueDataType = '';
  protected $rowValueType = GoogleCloudDatapipelinesV1Row::class;
  protected $rowValueDataType = '';

  
  public function setArrayValue(GoogleCloudDatapipelinesV1ArrayValue $arrayValue)
  {
    $this->arrayValue = $arrayValue;
  }
  
  public function getArrayValue()
  {
    return $this->arrayValue;
  }
  
  public function setAtomicValue(GoogleCloudDatapipelinesV1AtomicValue $atomicValue)
  {
    $this->atomicValue = $atomicValue;
  }
  
  public function getAtomicValue()
  {
    return $this->atomicValue;
  }
  
  public function setEnumValue(GoogleCloudDatapipelinesV1EnumerationValue $enumValue)
  {
    $this->enumValue = $enumValue;
  }
  
  public function getEnumValue()
  {
    return $this->enumValue;
  }
  
  public function setFixedBytesValue(GoogleCloudDatapipelinesV1FixedBytesValue $fixedBytesValue)
  {
    $this->fixedBytesValue = $fixedBytesValue;
  }
  
  public function getFixedBytesValue()
  {
    return $this->fixedBytesValue;
  }
  
  public function setIterableValue(GoogleCloudDatapipelinesV1IterableValue $iterableValue)
  {
    $this->iterableValue = $iterableValue;
  }
  
  public function getIterableValue()
  {
    return $this->iterableValue;
  }
  
  public function setMapValue(GoogleCloudDatapipelinesV1MapValue $mapValue)
  {
    $this->mapValue = $mapValue;
  }
  
  public function getMapValue()
  {
    return $this->mapValue;
  }
  
  public function setRowValue(GoogleCloudDatapipelinesV1Row $rowValue)
  {
    $this->rowValue = $rowValue;
  }
  
  public function getRowValue()
  {
    return $this->rowValue;
  }
}


class_alias(GoogleCloudDatapipelinesV1FieldValue::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1FieldValue');

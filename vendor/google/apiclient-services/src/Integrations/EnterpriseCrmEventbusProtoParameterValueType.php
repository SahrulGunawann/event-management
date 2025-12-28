<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoParameterValueType extends \Google\Model
{
  protected $booleanArrayType = EnterpriseCrmEventbusProtoBooleanParameterArray::class;
  protected $booleanArrayDataType = '';
  
  public $booleanValue;
  protected $doubleArrayType = EnterpriseCrmEventbusProtoDoubleParameterArray::class;
  protected $doubleArrayDataType = '';
  public $doubleValue;
  protected $intArrayType = EnterpriseCrmEventbusProtoIntParameterArray::class;
  protected $intArrayDataType = '';
  
  public $intValue;
  protected $protoArrayType = EnterpriseCrmEventbusProtoProtoParameterArray::class;
  protected $protoArrayDataType = '';
  
  public $protoValue;
  protected $serializedObjectValueType = EnterpriseCrmEventbusProtoSerializedObjectParameter::class;
  protected $serializedObjectValueDataType = '';
  protected $stringArrayType = EnterpriseCrmEventbusProtoStringParameterArray::class;
  protected $stringArrayDataType = '';
  
  public $stringValue;

  
  public function setBooleanArray(EnterpriseCrmEventbusProtoBooleanParameterArray $booleanArray)
  {
    $this->booleanArray = $booleanArray;
  }
  
  public function getBooleanArray()
  {
    return $this->booleanArray;
  }
  
  public function setBooleanValue($booleanValue)
  {
    $this->booleanValue = $booleanValue;
  }
  
  public function getBooleanValue()
  {
    return $this->booleanValue;
  }
  
  public function setDoubleArray(EnterpriseCrmEventbusProtoDoubleParameterArray $doubleArray)
  {
    $this->doubleArray = $doubleArray;
  }
  
  public function getDoubleArray()
  {
    return $this->doubleArray;
  }
  public function setDoubleValue($doubleValue)
  {
    $this->doubleValue = $doubleValue;
  }
  public function getDoubleValue()
  {
    return $this->doubleValue;
  }
  
  public function setIntArray(EnterpriseCrmEventbusProtoIntParameterArray $intArray)
  {
    $this->intArray = $intArray;
  }
  
  public function getIntArray()
  {
    return $this->intArray;
  }
  
  public function setIntValue($intValue)
  {
    $this->intValue = $intValue;
  }
  
  public function getIntValue()
  {
    return $this->intValue;
  }
  
  public function setProtoArray(EnterpriseCrmEventbusProtoProtoParameterArray $protoArray)
  {
    $this->protoArray = $protoArray;
  }
  
  public function getProtoArray()
  {
    return $this->protoArray;
  }
  
  public function setProtoValue($protoValue)
  {
    $this->protoValue = $protoValue;
  }
  
  public function getProtoValue()
  {
    return $this->protoValue;
  }
  
  public function setSerializedObjectValue(EnterpriseCrmEventbusProtoSerializedObjectParameter $serializedObjectValue)
  {
    $this->serializedObjectValue = $serializedObjectValue;
  }
  
  public function getSerializedObjectValue()
  {
    return $this->serializedObjectValue;
  }
  
  public function setStringArray(EnterpriseCrmEventbusProtoStringParameterArray $stringArray)
  {
    $this->stringArray = $stringArray;
  }
  
  public function getStringArray()
  {
    return $this->stringArray;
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


class_alias(EnterpriseCrmEventbusProtoParameterValueType::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoParameterValueType');

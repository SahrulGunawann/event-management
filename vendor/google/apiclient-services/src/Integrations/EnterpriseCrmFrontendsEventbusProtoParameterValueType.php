<?php


namespace Google\Service\Integrations;

class EnterpriseCrmFrontendsEventbusProtoParameterValueType extends \Google\Model
{
  protected $booleanArrayType = EnterpriseCrmFrontendsEventbusProtoBooleanParameterArray::class;
  protected $booleanArrayDataType = '';
  
  public $booleanValue;
  protected $doubleArrayType = EnterpriseCrmFrontendsEventbusProtoDoubleParameterArray::class;
  protected $doubleArrayDataType = '';
  public $doubleValue;
  protected $intArrayType = EnterpriseCrmFrontendsEventbusProtoIntParameterArray::class;
  protected $intArrayDataType = '';
  
  public $intValue;
  
  public $jsonValue;
  protected $protoArrayType = EnterpriseCrmFrontendsEventbusProtoProtoParameterArray::class;
  protected $protoArrayDataType = '';
  
  public $protoValue;
  protected $serializedObjectValueType = EnterpriseCrmFrontendsEventbusProtoSerializedObjectParameter::class;
  protected $serializedObjectValueDataType = '';
  protected $stringArrayType = EnterpriseCrmFrontendsEventbusProtoStringParameterArray::class;
  protected $stringArrayDataType = '';
  
  public $stringValue;

  
  public function setBooleanArray(EnterpriseCrmFrontendsEventbusProtoBooleanParameterArray $booleanArray)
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
  
  public function setDoubleArray(EnterpriseCrmFrontendsEventbusProtoDoubleParameterArray $doubleArray)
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
  
  public function setIntArray(EnterpriseCrmFrontendsEventbusProtoIntParameterArray $intArray)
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
  
  public function setJsonValue($jsonValue)
  {
    $this->jsonValue = $jsonValue;
  }
  
  public function getJsonValue()
  {
    return $this->jsonValue;
  }
  
  public function setProtoArray(EnterpriseCrmFrontendsEventbusProtoProtoParameterArray $protoArray)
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
  
  public function setSerializedObjectValue(EnterpriseCrmFrontendsEventbusProtoSerializedObjectParameter $serializedObjectValue)
  {
    $this->serializedObjectValue = $serializedObjectValue;
  }
  
  public function getSerializedObjectValue()
  {
    return $this->serializedObjectValue;
  }
  
  public function setStringArray(EnterpriseCrmFrontendsEventbusProtoStringParameterArray $stringArray)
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


class_alias(EnterpriseCrmFrontendsEventbusProtoParameterValueType::class, 'Google_Service_Integrations_EnterpriseCrmFrontendsEventbusProtoParameterValueType');

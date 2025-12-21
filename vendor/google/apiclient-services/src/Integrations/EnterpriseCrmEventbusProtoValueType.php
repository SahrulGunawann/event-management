<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoValueType extends \Google\Model
{
  
  public $booleanValue;
  protected $doubleArrayType = EnterpriseCrmEventbusProtoDoubleArray::class;
  protected $doubleArrayDataType = '';
  public $doubleValue;
  protected $intArrayType = EnterpriseCrmEventbusProtoIntArray::class;
  protected $intArrayDataType = '';
  
  public $intValue;
  
  public $protoValue;
  protected $stringArrayType = EnterpriseCrmEventbusProtoStringArray::class;
  protected $stringArrayDataType = '';
  
  public $stringValue;

  
  public function setBooleanValue($booleanValue)
  {
    $this->booleanValue = $booleanValue;
  }
  
  public function getBooleanValue()
  {
    return $this->booleanValue;
  }
  
  public function setDoubleArray(EnterpriseCrmEventbusProtoDoubleArray $doubleArray)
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
  
  public function setIntArray(EnterpriseCrmEventbusProtoIntArray $intArray)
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
  
  public function setProtoValue($protoValue)
  {
    $this->protoValue = $protoValue;
  }
  
  public function getProtoValue()
  {
    return $this->protoValue;
  }
  
  public function setStringArray(EnterpriseCrmEventbusProtoStringArray $stringArray)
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


class_alias(EnterpriseCrmEventbusProtoValueType::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoValueType');

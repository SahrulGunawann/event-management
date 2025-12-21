<?php


namespace Google\Service\Script;

class Value extends \Google\Model
{
  
  public $boolValue;
  
  public $bytesValue;
  
  public $dateValue;
  protected $listValueType = ListValue::class;
  protected $listValueDataType = '';
  
  public $nullValue;
  public $numberValue;
  
  public $protoValue;
  
  public $stringValue;
  protected $structValueType = Struct::class;
  protected $structValueDataType = '';

  
  public function setBoolValue($boolValue)
  {
    $this->boolValue = $boolValue;
  }
  
  public function getBoolValue()
  {
    return $this->boolValue;
  }
  
  public function setBytesValue($bytesValue)
  {
    $this->bytesValue = $bytesValue;
  }
  
  public function getBytesValue()
  {
    return $this->bytesValue;
  }
  
  public function setDateValue($dateValue)
  {
    $this->dateValue = $dateValue;
  }
  
  public function getDateValue()
  {
    return $this->dateValue;
  }
  
  public function setListValue(ListValue $listValue)
  {
    $this->listValue = $listValue;
  }
  
  public function getListValue()
  {
    return $this->listValue;
  }
  
  public function setNullValue($nullValue)
  {
    $this->nullValue = $nullValue;
  }
  
  public function getNullValue()
  {
    return $this->nullValue;
  }
  public function setNumberValue($numberValue)
  {
    $this->numberValue = $numberValue;
  }
  public function getNumberValue()
  {
    return $this->numberValue;
  }
  
  public function setProtoValue($protoValue)
  {
    $this->protoValue = $protoValue;
  }
  
  public function getProtoValue()
  {
    return $this->protoValue;
  }
  
  public function setStringValue($stringValue)
  {
    $this->stringValue = $stringValue;
  }
  
  public function getStringValue()
  {
    return $this->stringValue;
  }
  
  public function setStructValue(Struct $structValue)
  {
    $this->structValue = $structValue;
  }
  
  public function getStructValue()
  {
    return $this->structValue;
  }
}


class_alias(Value::class, 'Google_Service_Script_Value');

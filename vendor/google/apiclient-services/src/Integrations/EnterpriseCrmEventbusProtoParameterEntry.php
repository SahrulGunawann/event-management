<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoParameterEntry extends \Google\Model
{
  
  public $key;
  
  public $masked;
  protected $valueType = EnterpriseCrmEventbusProtoParameterValueType::class;
  protected $valueDataType = '';

  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setMasked($masked)
  {
    $this->masked = $masked;
  }
  
  public function getMasked()
  {
    return $this->masked;
  }
  
  public function setValue(EnterpriseCrmEventbusProtoParameterValueType $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(EnterpriseCrmEventbusProtoParameterEntry::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoParameterEntry');

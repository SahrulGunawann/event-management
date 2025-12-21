<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoParameterMapEntry extends \Google\Model
{
  protected $keyType = EnterpriseCrmEventbusProtoParameterMapField::class;
  protected $keyDataType = '';
  protected $valueType = EnterpriseCrmEventbusProtoParameterMapField::class;
  protected $valueDataType = '';

  
  public function setKey(EnterpriseCrmEventbusProtoParameterMapField $key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setValue(EnterpriseCrmEventbusProtoParameterMapField $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(EnterpriseCrmEventbusProtoParameterMapEntry::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoParameterMapEntry');

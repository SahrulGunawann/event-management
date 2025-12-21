<?php


namespace Google\Service\Integrations;

class EnterpriseCrmFrontendsEventbusProtoParameterMapEntry extends \Google\Model
{
  protected $keyType = EnterpriseCrmFrontendsEventbusProtoParameterMapField::class;
  protected $keyDataType = '';
  protected $valueType = EnterpriseCrmFrontendsEventbusProtoParameterMapField::class;
  protected $valueDataType = '';

  
  public function setKey(EnterpriseCrmFrontendsEventbusProtoParameterMapField $key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setValue(EnterpriseCrmFrontendsEventbusProtoParameterMapField $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(EnterpriseCrmFrontendsEventbusProtoParameterMapEntry::class, 'Google_Service_Integrations_EnterpriseCrmFrontendsEventbusProtoParameterMapEntry');

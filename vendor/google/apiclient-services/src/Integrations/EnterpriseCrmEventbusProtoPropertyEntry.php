<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoPropertyEntry extends \Google\Model
{
  
  public $key;
  protected $valueType = EnterpriseCrmEventbusProtoValueType::class;
  protected $valueDataType = '';

  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setValue(EnterpriseCrmEventbusProtoValueType $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(EnterpriseCrmEventbusProtoPropertyEntry::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoPropertyEntry');

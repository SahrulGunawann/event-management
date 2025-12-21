<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoProtoParameterArray extends \Google\Collection
{
  protected $collection_key = 'protoValues';
  
  public $protoValues;

  
  public function setProtoValues($protoValues)
  {
    $this->protoValues = $protoValues;
  }
  
  public function getProtoValues()
  {
    return $this->protoValues;
  }
}


class_alias(EnterpriseCrmEventbusProtoProtoParameterArray::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoProtoParameterArray');

<?php


namespace Google\Service\Integrations;

class EnterpriseCrmFrontendsEventbusProtoProtoParameterArray extends \Google\Collection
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


class_alias(EnterpriseCrmFrontendsEventbusProtoProtoParameterArray::class, 'Google_Service_Integrations_EnterpriseCrmFrontendsEventbusProtoProtoParameterArray');

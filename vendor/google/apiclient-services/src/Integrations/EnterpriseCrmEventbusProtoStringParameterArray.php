<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoStringParameterArray extends \Google\Collection
{
  protected $collection_key = 'stringValues';
  
  public $stringValues;

  
  public function setStringValues($stringValues)
  {
    $this->stringValues = $stringValues;
  }
  
  public function getStringValues()
  {
    return $this->stringValues;
  }
}


class_alias(EnterpriseCrmEventbusProtoStringParameterArray::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoStringParameterArray');

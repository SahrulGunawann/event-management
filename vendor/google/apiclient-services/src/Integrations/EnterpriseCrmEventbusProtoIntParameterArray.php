<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoIntParameterArray extends \Google\Collection
{
  protected $collection_key = 'intValues';
  
  public $intValues;

  
  public function setIntValues($intValues)
  {
    $this->intValues = $intValues;
  }
  
  public function getIntValues()
  {
    return $this->intValues;
  }
}


class_alias(EnterpriseCrmEventbusProtoIntParameterArray::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoIntParameterArray');

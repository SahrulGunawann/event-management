<?php


namespace Google\Service\Integrations;

class EnterpriseCrmFrontendsEventbusProtoDoubleParameterArray extends \Google\Collection
{
  protected $collection_key = 'doubleValues';
  public $doubleValues;

  public function setDoubleValues($doubleValues)
  {
    $this->doubleValues = $doubleValues;
  }
  public function getDoubleValues()
  {
    return $this->doubleValues;
  }
}


class_alias(EnterpriseCrmFrontendsEventbusProtoDoubleParameterArray::class, 'Google_Service_Integrations_EnterpriseCrmFrontendsEventbusProtoDoubleParameterArray');

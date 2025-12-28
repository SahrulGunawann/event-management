<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoDoubleArray extends \Google\Collection
{
  protected $collection_key = 'values';
  public $values;

  public function setValues($values)
  {
    $this->values = $values;
  }
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(EnterpriseCrmEventbusProtoDoubleArray::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoDoubleArray');

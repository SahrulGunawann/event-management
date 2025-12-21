<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoBooleanParameterArray extends \Google\Collection
{
  protected $collection_key = 'booleanValues';
  
  public $booleanValues;

  
  public function setBooleanValues($booleanValues)
  {
    $this->booleanValues = $booleanValues;
  }
  
  public function getBooleanValues()
  {
    return $this->booleanValues;
  }
}


class_alias(EnterpriseCrmEventbusProtoBooleanParameterArray::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoBooleanParameterArray');

<?php


namespace Google\Service\Integrations;

class EnterpriseCrmFrontendsEventbusProtoBooleanParameterArray extends \Google\Collection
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


class_alias(EnterpriseCrmFrontendsEventbusProtoBooleanParameterArray::class, 'Google_Service_Integrations_EnterpriseCrmFrontendsEventbusProtoBooleanParameterArray');

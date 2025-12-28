<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoCombinedCondition extends \Google\Collection
{
  protected $collection_key = 'conditions';
  protected $conditionsType = EnterpriseCrmEventbusProtoCondition::class;
  protected $conditionsDataType = 'array';

  
  public function setConditions($conditions)
  {
    $this->conditions = $conditions;
  }
  
  public function getConditions()
  {
    return $this->conditions;
  }
}


class_alias(EnterpriseCrmEventbusProtoCombinedCondition::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoCombinedCondition');

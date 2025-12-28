<?php


namespace Google\Service\DisplayVideo;

class AlgorithmRulesRule extends \Google\Collection
{
  protected $collection_key = 'conditions';
  protected $conditionsType = AlgorithmRulesRuleCondition::class;
  protected $conditionsDataType = 'array';
  protected $defaultReturnValueType = AlgorithmRulesSignalValue::class;
  protected $defaultReturnValueDataType = '';

  
  public function setConditions($conditions)
  {
    $this->conditions = $conditions;
  }
  
  public function getConditions()
  {
    return $this->conditions;
  }
  
  public function setDefaultReturnValue(AlgorithmRulesSignalValue $defaultReturnValue)
  {
    $this->defaultReturnValue = $defaultReturnValue;
  }
  
  public function getDefaultReturnValue()
  {
    return $this->defaultReturnValue;
  }
}


class_alias(AlgorithmRulesRule::class, 'Google_Service_DisplayVideo_AlgorithmRulesRule');

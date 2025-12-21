<?php


namespace Google\Service\DisplayVideo;

class AlgorithmRulesRuleset extends \Google\Collection
{
  
  public const AGGREGATION_TYPE_RULE_AGGREGATION_TYPE_UNSPECIFIED = 'RULE_AGGREGATION_TYPE_UNSPECIFIED';
  
  public const AGGREGATION_TYPE_SUM_OF_VALUES = 'SUM_OF_VALUES';
  
  public const AGGREGATION_TYPE_PRODUCT_OF_VALUES = 'PRODUCT_OF_VALUES';
  
  public const AGGREGATION_TYPE_MAXIMUM_VALUE = 'MAXIMUM_VALUE';
  protected $collection_key = 'rules';
  
  public $aggregationType;
  
  public $maxValue;
  protected $rulesType = AlgorithmRulesRule::class;
  protected $rulesDataType = 'array';

  
  public function setAggregationType($aggregationType)
  {
    $this->aggregationType = $aggregationType;
  }
  
  public function getAggregationType()
  {
    return $this->aggregationType;
  }
  public function setMaxValue($maxValue)
  {
    $this->maxValue = $maxValue;
  }
  public function getMaxValue()
  {
    return $this->maxValue;
  }
  
  public function setRules($rules)
  {
    $this->rules = $rules;
  }
  
  public function getRules()
  {
    return $this->rules;
  }
}


class_alias(AlgorithmRulesRuleset::class, 'Google_Service_DisplayVideo_AlgorithmRulesRuleset');

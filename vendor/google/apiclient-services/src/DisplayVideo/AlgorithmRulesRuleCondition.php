<?php


namespace Google\Service\DisplayVideo;

class AlgorithmRulesRuleCondition extends \Google\Collection
{
  protected $collection_key = 'signalComparisons';
  protected $returnValueType = AlgorithmRulesSignalValue::class;
  protected $returnValueDataType = '';
  protected $signalComparisonsType = AlgorithmRulesSignalComparison::class;
  protected $signalComparisonsDataType = 'array';

  
  public function setReturnValue(AlgorithmRulesSignalValue $returnValue)
  {
    $this->returnValue = $returnValue;
  }
  
  public function getReturnValue()
  {
    return $this->returnValue;
  }
  
  public function setSignalComparisons($signalComparisons)
  {
    $this->signalComparisons = $signalComparisons;
  }
  
  public function getSignalComparisons()
  {
    return $this->signalComparisons;
  }
}


class_alias(AlgorithmRulesRuleCondition::class, 'Google_Service_DisplayVideo_AlgorithmRulesRuleCondition');

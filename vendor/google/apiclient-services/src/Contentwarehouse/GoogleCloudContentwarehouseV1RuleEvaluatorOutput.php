<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1RuleEvaluatorOutput extends \Google\Collection
{
  protected $collection_key = 'triggeredRules';
  protected $invalidRulesType = GoogleCloudContentwarehouseV1InvalidRule::class;
  protected $invalidRulesDataType = 'array';
  protected $matchedRulesType = GoogleCloudContentwarehouseV1Rule::class;
  protected $matchedRulesDataType = 'array';
  protected $triggeredRulesType = GoogleCloudContentwarehouseV1Rule::class;
  protected $triggeredRulesDataType = 'array';

  
  public function setInvalidRules($invalidRules)
  {
    $this->invalidRules = $invalidRules;
  }
  
  public function getInvalidRules()
  {
    return $this->invalidRules;
  }
  
  public function setMatchedRules($matchedRules)
  {
    $this->matchedRules = $matchedRules;
  }
  
  public function getMatchedRules()
  {
    return $this->matchedRules;
  }
  
  public function setTriggeredRules($triggeredRules)
  {
    $this->triggeredRules = $triggeredRules;
  }
  
  public function getTriggeredRules()
  {
    return $this->triggeredRules;
  }
}


class_alias(GoogleCloudContentwarehouseV1RuleEvaluatorOutput::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1RuleEvaluatorOutput');

<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1RuleActionsPair extends \Google\Collection
{
  protected $collection_key = 'actionOutputs';
  protected $actionOutputsType = GoogleCloudContentwarehouseV1ActionOutput::class;
  protected $actionOutputsDataType = 'array';
  protected $ruleType = GoogleCloudContentwarehouseV1Rule::class;
  protected $ruleDataType = '';

  
  public function setActionOutputs($actionOutputs)
  {
    $this->actionOutputs = $actionOutputs;
  }
  
  public function getActionOutputs()
  {
    return $this->actionOutputs;
  }
  
  public function setRule(GoogleCloudContentwarehouseV1Rule $rule)
  {
    $this->rule = $rule;
  }
  
  public function getRule()
  {
    return $this->rule;
  }
}


class_alias(GoogleCloudContentwarehouseV1RuleActionsPair::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1RuleActionsPair');

<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1ActionExecutorOutput extends \Google\Collection
{
  protected $collection_key = 'ruleActionsPairs';
  protected $ruleActionsPairsType = GoogleCloudContentwarehouseV1RuleActionsPair::class;
  protected $ruleActionsPairsDataType = 'array';

  
  public function setRuleActionsPairs($ruleActionsPairs)
  {
    $this->ruleActionsPairs = $ruleActionsPairs;
  }
  
  public function getRuleActionsPairs()
  {
    return $this->ruleActionsPairs;
  }
}


class_alias(GoogleCloudContentwarehouseV1ActionExecutorOutput::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1ActionExecutorOutput');

<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1UpdateRuleSetRequest extends \Google\Model
{
  protected $ruleSetType = GoogleCloudContentwarehouseV1RuleSet::class;
  protected $ruleSetDataType = '';

  
  public function setRuleSet(GoogleCloudContentwarehouseV1RuleSet $ruleSet)
  {
    $this->ruleSet = $ruleSet;
  }
  
  public function getRuleSet()
  {
    return $this->ruleSet;
  }
}


class_alias(GoogleCloudContentwarehouseV1UpdateRuleSetRequest::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1UpdateRuleSetRequest');

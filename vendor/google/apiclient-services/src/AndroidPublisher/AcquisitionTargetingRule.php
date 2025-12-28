<?php


namespace Google\Service\AndroidPublisher;

class AcquisitionTargetingRule extends \Google\Model
{
  protected $scopeType = TargetingRuleScope::class;
  protected $scopeDataType = '';

  
  public function setScope(TargetingRuleScope $scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
}


class_alias(AcquisitionTargetingRule::class, 'Google_Service_AndroidPublisher_AcquisitionTargetingRule');

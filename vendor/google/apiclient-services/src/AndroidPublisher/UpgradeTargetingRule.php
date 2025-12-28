<?php


namespace Google\Service\AndroidPublisher;

class UpgradeTargetingRule extends \Google\Model
{
  
  public $billingPeriodDuration;
  
  public $oncePerUser;
  protected $scopeType = TargetingRuleScope::class;
  protected $scopeDataType = '';

  
  public function setBillingPeriodDuration($billingPeriodDuration)
  {
    $this->billingPeriodDuration = $billingPeriodDuration;
  }
  
  public function getBillingPeriodDuration()
  {
    return $this->billingPeriodDuration;
  }
  
  public function setOncePerUser($oncePerUser)
  {
    $this->oncePerUser = $oncePerUser;
  }
  
  public function getOncePerUser()
  {
    return $this->oncePerUser;
  }
  
  public function setScope(TargetingRuleScope $scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
}


class_alias(UpgradeTargetingRule::class, 'Google_Service_AndroidPublisher_UpgradeTargetingRule');

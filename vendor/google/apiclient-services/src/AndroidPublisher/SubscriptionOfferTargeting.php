<?php


namespace Google\Service\AndroidPublisher;

class SubscriptionOfferTargeting extends \Google\Model
{
  protected $acquisitionRuleType = AcquisitionTargetingRule::class;
  protected $acquisitionRuleDataType = '';
  protected $upgradeRuleType = UpgradeTargetingRule::class;
  protected $upgradeRuleDataType = '';

  
  public function setAcquisitionRule(AcquisitionTargetingRule $acquisitionRule)
  {
    $this->acquisitionRule = $acquisitionRule;
  }
  
  public function getAcquisitionRule()
  {
    return $this->acquisitionRule;
  }
  
  public function setUpgradeRule(UpgradeTargetingRule $upgradeRule)
  {
    $this->upgradeRule = $upgradeRule;
  }
  
  public function getUpgradeRule()
  {
    return $this->upgradeRule;
  }
}


class_alias(SubscriptionOfferTargeting::class, 'Google_Service_AndroidPublisher_SubscriptionOfferTargeting');

<?php


namespace Google\Service\AndroidPublisher;

class TargetingRuleScope extends \Google\Model
{
  protected $anySubscriptionInAppType = TargetingRuleScopeAnySubscriptionInApp::class;
  protected $anySubscriptionInAppDataType = '';
  
  public $specificSubscriptionInApp;
  protected $thisSubscriptionType = TargetingRuleScopeThisSubscription::class;
  protected $thisSubscriptionDataType = '';

  
  public function setAnySubscriptionInApp(TargetingRuleScopeAnySubscriptionInApp $anySubscriptionInApp)
  {
    $this->anySubscriptionInApp = $anySubscriptionInApp;
  }
  
  public function getAnySubscriptionInApp()
  {
    return $this->anySubscriptionInApp;
  }
  
  public function setSpecificSubscriptionInApp($specificSubscriptionInApp)
  {
    $this->specificSubscriptionInApp = $specificSubscriptionInApp;
  }
  
  public function getSpecificSubscriptionInApp()
  {
    return $this->specificSubscriptionInApp;
  }
  
  public function setThisSubscription(TargetingRuleScopeThisSubscription $thisSubscription)
  {
    $this->thisSubscription = $thisSubscription;
  }
  
  public function getThisSubscription()
  {
    return $this->thisSubscription;
  }
}


class_alias(TargetingRuleScope::class, 'Google_Service_AndroidPublisher_TargetingRuleScope');

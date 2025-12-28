<?php


namespace Google\Service\PaymentsResellerSubscription;

class SubscriptionUpgradeDowngradeDetails extends \Google\Model
{
  
  public const BILLING_CYCLE_SPEC_BILLING_CYCLE_SPEC_UNSPECIFIED = 'BILLING_CYCLE_SPEC_UNSPECIFIED';
  
  public const BILLING_CYCLE_SPEC_BILLING_CYCLE_SPEC_ALIGN_WITH_PREVIOUS_SUBSCRIPTION = 'BILLING_CYCLE_SPEC_ALIGN_WITH_PREVIOUS_SUBSCRIPTION';
  
  public const BILLING_CYCLE_SPEC_BILLING_CYCLE_SPEC_START_IMMEDIATELY = 'BILLING_CYCLE_SPEC_START_IMMEDIATELY';
  
  public const BILLING_CYCLE_SPEC_BILLING_CYCLE_SPEC_DEFERRED_TO_NEXT_RECURRENCE = 'BILLING_CYCLE_SPEC_DEFERRED_TO_NEXT_RECURRENCE';
  
  public $billingCycleSpec;
  
  public $previousSubscriptionId;

  
  public function setBillingCycleSpec($billingCycleSpec)
  {
    $this->billingCycleSpec = $billingCycleSpec;
  }
  
  public function getBillingCycleSpec()
  {
    return $this->billingCycleSpec;
  }
  
  public function setPreviousSubscriptionId($previousSubscriptionId)
  {
    $this->previousSubscriptionId = $previousSubscriptionId;
  }
  
  public function getPreviousSubscriptionId()
  {
    return $this->previousSubscriptionId;
  }
}


class_alias(SubscriptionUpgradeDowngradeDetails::class, 'Google_Service_PaymentsResellerSubscription_SubscriptionUpgradeDowngradeDetails');

<?php


namespace Google\Service\AndroidPublisher;

class InstallmentsBasePlanType extends \Google\Model
{
  
  public const PRORATION_MODE_SUBSCRIPTION_PRORATION_MODE_UNSPECIFIED = 'SUBSCRIPTION_PRORATION_MODE_UNSPECIFIED';
  
  public const PRORATION_MODE_SUBSCRIPTION_PRORATION_MODE_CHARGE_ON_NEXT_BILLING_DATE = 'SUBSCRIPTION_PRORATION_MODE_CHARGE_ON_NEXT_BILLING_DATE';
  
  public const PRORATION_MODE_SUBSCRIPTION_PRORATION_MODE_CHARGE_FULL_PRICE_IMMEDIATELY = 'SUBSCRIPTION_PRORATION_MODE_CHARGE_FULL_PRICE_IMMEDIATELY';
  
  public const RENEWAL_TYPE_RENEWAL_TYPE_UNSPECIFIED = 'RENEWAL_TYPE_UNSPECIFIED';
  
  public const RENEWAL_TYPE_RENEWAL_TYPE_RENEWS_WITHOUT_COMMITMENT = 'RENEWAL_TYPE_RENEWS_WITHOUT_COMMITMENT';
  
  public const RENEWAL_TYPE_RENEWAL_TYPE_RENEWS_WITH_COMMITMENT = 'RENEWAL_TYPE_RENEWS_WITH_COMMITMENT';
  
  public const RESUBSCRIBE_STATE_RESUBSCRIBE_STATE_UNSPECIFIED = 'RESUBSCRIBE_STATE_UNSPECIFIED';
  
  public const RESUBSCRIBE_STATE_RESUBSCRIBE_STATE_ACTIVE = 'RESUBSCRIBE_STATE_ACTIVE';
  
  public const RESUBSCRIBE_STATE_RESUBSCRIBE_STATE_INACTIVE = 'RESUBSCRIBE_STATE_INACTIVE';
  
  public $accountHoldDuration;
  
  public $billingPeriodDuration;
  
  public $committedPaymentsCount;
  
  public $gracePeriodDuration;
  
  public $prorationMode;
  
  public $renewalType;
  
  public $resubscribeState;

  
  public function setAccountHoldDuration($accountHoldDuration)
  {
    $this->accountHoldDuration = $accountHoldDuration;
  }
  
  public function getAccountHoldDuration()
  {
    return $this->accountHoldDuration;
  }
  
  public function setBillingPeriodDuration($billingPeriodDuration)
  {
    $this->billingPeriodDuration = $billingPeriodDuration;
  }
  
  public function getBillingPeriodDuration()
  {
    return $this->billingPeriodDuration;
  }
  
  public function setCommittedPaymentsCount($committedPaymentsCount)
  {
    $this->committedPaymentsCount = $committedPaymentsCount;
  }
  
  public function getCommittedPaymentsCount()
  {
    return $this->committedPaymentsCount;
  }
  
  public function setGracePeriodDuration($gracePeriodDuration)
  {
    $this->gracePeriodDuration = $gracePeriodDuration;
  }
  
  public function getGracePeriodDuration()
  {
    return $this->gracePeriodDuration;
  }
  
  public function setProrationMode($prorationMode)
  {
    $this->prorationMode = $prorationMode;
  }
  
  public function getProrationMode()
  {
    return $this->prorationMode;
  }
  
  public function setRenewalType($renewalType)
  {
    $this->renewalType = $renewalType;
  }
  
  public function getRenewalType()
  {
    return $this->renewalType;
  }
  
  public function setResubscribeState($resubscribeState)
  {
    $this->resubscribeState = $resubscribeState;
  }
  
  public function getResubscribeState()
  {
    return $this->resubscribeState;
  }
}


class_alias(InstallmentsBasePlanType::class, 'Google_Service_AndroidPublisher_InstallmentsBasePlanType');

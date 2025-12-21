<?php


namespace Google\Service\AndroidPublisher;

class AutoRenewingBasePlanType extends \Google\Model
{
  
  public const PRORATION_MODE_SUBSCRIPTION_PRORATION_MODE_UNSPECIFIED = 'SUBSCRIPTION_PRORATION_MODE_UNSPECIFIED';
  
  public const PRORATION_MODE_SUBSCRIPTION_PRORATION_MODE_CHARGE_ON_NEXT_BILLING_DATE = 'SUBSCRIPTION_PRORATION_MODE_CHARGE_ON_NEXT_BILLING_DATE';
  
  public const PRORATION_MODE_SUBSCRIPTION_PRORATION_MODE_CHARGE_FULL_PRICE_IMMEDIATELY = 'SUBSCRIPTION_PRORATION_MODE_CHARGE_FULL_PRICE_IMMEDIATELY';
  
  public const RESUBSCRIBE_STATE_RESUBSCRIBE_STATE_UNSPECIFIED = 'RESUBSCRIBE_STATE_UNSPECIFIED';
  
  public const RESUBSCRIBE_STATE_RESUBSCRIBE_STATE_ACTIVE = 'RESUBSCRIBE_STATE_ACTIVE';
  
  public const RESUBSCRIBE_STATE_RESUBSCRIBE_STATE_INACTIVE = 'RESUBSCRIBE_STATE_INACTIVE';
  
  public $accountHoldDuration;
  
  public $billingPeriodDuration;
  
  public $gracePeriodDuration;
  
  public $legacyCompatible;
  
  public $legacyCompatibleSubscriptionOfferId;
  
  public $prorationMode;
  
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
  
  public function setGracePeriodDuration($gracePeriodDuration)
  {
    $this->gracePeriodDuration = $gracePeriodDuration;
  }
  
  public function getGracePeriodDuration()
  {
    return $this->gracePeriodDuration;
  }
  
  public function setLegacyCompatible($legacyCompatible)
  {
    $this->legacyCompatible = $legacyCompatible;
  }
  
  public function getLegacyCompatible()
  {
    return $this->legacyCompatible;
  }
  
  public function setLegacyCompatibleSubscriptionOfferId($legacyCompatibleSubscriptionOfferId)
  {
    $this->legacyCompatibleSubscriptionOfferId = $legacyCompatibleSubscriptionOfferId;
  }
  
  public function getLegacyCompatibleSubscriptionOfferId()
  {
    return $this->legacyCompatibleSubscriptionOfferId;
  }
  
  public function setProrationMode($prorationMode)
  {
    $this->prorationMode = $prorationMode;
  }
  
  public function getProrationMode()
  {
    return $this->prorationMode;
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


class_alias(AutoRenewingBasePlanType::class, 'Google_Service_AndroidPublisher_AutoRenewingBasePlanType');

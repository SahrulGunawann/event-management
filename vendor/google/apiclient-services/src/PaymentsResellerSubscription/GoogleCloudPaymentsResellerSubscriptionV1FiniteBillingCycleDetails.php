<?php


namespace Google\Service\PaymentsResellerSubscription;

class GoogleCloudPaymentsResellerSubscriptionV1FiniteBillingCycleDetails extends \Google\Model
{
  
  public $billingCycleCountLimit;

  
  public function setBillingCycleCountLimit($billingCycleCountLimit)
  {
    $this->billingCycleCountLimit = $billingCycleCountLimit;
  }
  
  public function getBillingCycleCountLimit()
  {
    return $this->billingCycleCountLimit;
  }
}


class_alias(GoogleCloudPaymentsResellerSubscriptionV1FiniteBillingCycleDetails::class, 'Google_Service_PaymentsResellerSubscription_GoogleCloudPaymentsResellerSubscriptionV1FiniteBillingCycleDetails');

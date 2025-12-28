<?php


namespace Google\Service\PaymentsResellerSubscription;

class FiniteBillingCycleDetails extends \Google\Model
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


class_alias(FiniteBillingCycleDetails::class, 'Google_Service_PaymentsResellerSubscription_FiniteBillingCycleDetails');

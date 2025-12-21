<?php


namespace Google\Service\PaymentsResellerSubscription;

class GoogleCloudPaymentsResellerSubscriptionV1ExtendSubscriptionResponse extends \Google\Model
{
  
  public $cycleEndTime;
  
  public $freeTrialEndTime;
  
  public $renewalTime;

  
  public function setCycleEndTime($cycleEndTime)
  {
    $this->cycleEndTime = $cycleEndTime;
  }
  
  public function getCycleEndTime()
  {
    return $this->cycleEndTime;
  }
  
  public function setFreeTrialEndTime($freeTrialEndTime)
  {
    $this->freeTrialEndTime = $freeTrialEndTime;
  }
  
  public function getFreeTrialEndTime()
  {
    return $this->freeTrialEndTime;
  }
  
  public function setRenewalTime($renewalTime)
  {
    $this->renewalTime = $renewalTime;
  }
  
  public function getRenewalTime()
  {
    return $this->renewalTime;
  }
}


class_alias(GoogleCloudPaymentsResellerSubscriptionV1ExtendSubscriptionResponse::class, 'Google_Service_PaymentsResellerSubscription_GoogleCloudPaymentsResellerSubscriptionV1ExtendSubscriptionResponse');

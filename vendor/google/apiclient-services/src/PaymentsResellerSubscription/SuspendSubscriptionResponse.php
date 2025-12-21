<?php


namespace Google\Service\PaymentsResellerSubscription;

class SuspendSubscriptionResponse extends \Google\Model
{
  protected $subscriptionType = Subscription::class;
  protected $subscriptionDataType = '';

  
  public function setSubscription(Subscription $subscription)
  {
    $this->subscription = $subscription;
  }
  
  public function getSubscription()
  {
    return $this->subscription;
  }
}


class_alias(SuspendSubscriptionResponse::class, 'Google_Service_PaymentsResellerSubscription_SuspendSubscriptionResponse');

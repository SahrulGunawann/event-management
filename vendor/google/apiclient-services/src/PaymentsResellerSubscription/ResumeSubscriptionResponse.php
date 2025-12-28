<?php


namespace Google\Service\PaymentsResellerSubscription;

class ResumeSubscriptionResponse extends \Google\Model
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


class_alias(ResumeSubscriptionResponse::class, 'Google_Service_PaymentsResellerSubscription_ResumeSubscriptionResponse');

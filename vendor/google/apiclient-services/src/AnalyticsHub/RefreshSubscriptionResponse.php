<?php


namespace Google\Service\AnalyticsHub;

class RefreshSubscriptionResponse extends \Google\Model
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


class_alias(RefreshSubscriptionResponse::class, 'Google_Service_AnalyticsHub_RefreshSubscriptionResponse');

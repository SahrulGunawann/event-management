<?php


namespace Google\Service\AnalyticsHub;

class SubscribeDataExchangeResponse extends \Google\Model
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


class_alias(SubscribeDataExchangeResponse::class, 'Google_Service_AnalyticsHub_SubscribeDataExchangeResponse');

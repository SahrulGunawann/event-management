<?php


namespace Google\Service\AnalyticsHub;

class DestinationPubSubSubscription extends \Google\Model
{
  protected $pubsubSubscriptionType = GooglePubsubV1Subscription::class;
  protected $pubsubSubscriptionDataType = '';

  
  public function setPubsubSubscription(GooglePubsubV1Subscription $pubsubSubscription)
  {
    $this->pubsubSubscription = $pubsubSubscription;
  }
  
  public function getPubsubSubscription()
  {
    return $this->pubsubSubscription;
  }
}


class_alias(DestinationPubSubSubscription::class, 'Google_Service_AnalyticsHub_DestinationPubSubSubscription');

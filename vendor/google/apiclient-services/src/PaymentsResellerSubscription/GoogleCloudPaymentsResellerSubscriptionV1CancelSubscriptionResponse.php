<?php


namespace Google\Service\PaymentsResellerSubscription;

class GoogleCloudPaymentsResellerSubscriptionV1CancelSubscriptionResponse extends \Google\Model
{
  protected $subscriptionType = GoogleCloudPaymentsResellerSubscriptionV1Subscription::class;
  protected $subscriptionDataType = '';

  
  public function setSubscription(GoogleCloudPaymentsResellerSubscriptionV1Subscription $subscription)
  {
    $this->subscription = $subscription;
  }
  
  public function getSubscription()
  {
    return $this->subscription;
  }
}


class_alias(GoogleCloudPaymentsResellerSubscriptionV1CancelSubscriptionResponse::class, 'Google_Service_PaymentsResellerSubscription_GoogleCloudPaymentsResellerSubscriptionV1CancelSubscriptionResponse');

<?php


namespace Google\Service\AndroidPublisher;

class ExternalSubscription extends \Google\Model
{
  
  public const SUBSCRIPTION_TYPE_SUBSCRIPTION_TYPE_UNSPECIFIED = 'SUBSCRIPTION_TYPE_UNSPECIFIED';
  
  public const SUBSCRIPTION_TYPE_RECURRING = 'RECURRING';
  
  public const SUBSCRIPTION_TYPE_PREPAID = 'PREPAID';
  
  public $subscriptionType;

  
  public function setSubscriptionType($subscriptionType)
  {
    $this->subscriptionType = $subscriptionType;
  }
  
  public function getSubscriptionType()
  {
    return $this->subscriptionType;
  }
}


class_alias(ExternalSubscription::class, 'Google_Service_AndroidPublisher_ExternalSubscription');

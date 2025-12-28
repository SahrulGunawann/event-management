<?php


namespace Google\Service\AnalyticsHub;

class AnalyticsHubSubscriptionInfo extends \Google\Model
{
  
  public $listing;
  
  public $subscription;

  
  public function setListing($listing)
  {
    $this->listing = $listing;
  }
  
  public function getListing()
  {
    return $this->listing;
  }
  
  public function setSubscription($subscription)
  {
    $this->subscription = $subscription;
  }
  
  public function getSubscription()
  {
    return $this->subscription;
  }
}


class_alias(AnalyticsHubSubscriptionInfo::class, 'Google_Service_AnalyticsHub_AnalyticsHubSubscriptionInfo');

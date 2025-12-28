<?php


namespace Google\Service\PaymentsResellerSubscription;

class SubscriptionLineItemBundleDetails extends \Google\Collection
{
  protected $collection_key = 'bundleElementDetails';
  protected $bundleElementDetailsType = SubscriptionLineItemBundleDetailsBundleElementDetails::class;
  protected $bundleElementDetailsDataType = 'array';

  
  public function setBundleElementDetails($bundleElementDetails)
  {
    $this->bundleElementDetails = $bundleElementDetails;
  }
  
  public function getBundleElementDetails()
  {
    return $this->bundleElementDetails;
  }
}


class_alias(SubscriptionLineItemBundleDetails::class, 'Google_Service_PaymentsResellerSubscription_SubscriptionLineItemBundleDetails');

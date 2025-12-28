<?php


namespace Google\Service\PaymentsResellerSubscription;

class GoogleCloudPaymentsResellerSubscriptionV1ProductBundleDetails extends \Google\Collection
{
  protected $collection_key = 'bundleElements';
  protected $bundleElementsType = GoogleCloudPaymentsResellerSubscriptionV1ProductBundleDetailsBundleElement::class;
  protected $bundleElementsDataType = 'array';
  
  public $entitlementMode;

  
  public function setBundleElements($bundleElements)
  {
    $this->bundleElements = $bundleElements;
  }
  
  public function getBundleElements()
  {
    return $this->bundleElements;
  }
  
  public function setEntitlementMode($entitlementMode)
  {
    $this->entitlementMode = $entitlementMode;
  }
  
  public function getEntitlementMode()
  {
    return $this->entitlementMode;
  }
}


class_alias(GoogleCloudPaymentsResellerSubscriptionV1ProductBundleDetails::class, 'Google_Service_PaymentsResellerSubscription_GoogleCloudPaymentsResellerSubscriptionV1ProductBundleDetails');

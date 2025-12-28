<?php


namespace Google\Service\PaymentsResellerSubscription;

class ProductBundleDetails extends \Google\Collection
{
  
  public const ENTITLEMENT_MODE_ENTITLEMENT_MODE_UNSPECIFIED = 'ENTITLEMENT_MODE_UNSPECIFIED';
  
  public const ENTITLEMENT_MODE_ENTITLEMENT_MODE_FULL = 'ENTITLEMENT_MODE_FULL';
  
  public const ENTITLEMENT_MODE_ENTITLEMENT_MODE_INCREMENTAL = 'ENTITLEMENT_MODE_INCREMENTAL';
  protected $collection_key = 'bundleElements';
  protected $bundleElementsType = ProductBundleDetailsBundleElement::class;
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


class_alias(ProductBundleDetails::class, 'Google_Service_PaymentsResellerSubscription_ProductBundleDetails');

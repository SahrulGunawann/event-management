<?php


namespace Google\Service\PaymentsResellerSubscription;

class GoogleCloudPaymentsResellerSubscriptionV1EntitleSubscriptionRequestLineItemEntitlementDetails extends \Google\Collection
{
  protected $collection_key = 'products';
  
  public $lineItemIndex;
  
  public $products;

  
  public function setLineItemIndex($lineItemIndex)
  {
    $this->lineItemIndex = $lineItemIndex;
  }
  
  public function getLineItemIndex()
  {
    return $this->lineItemIndex;
  }
  
  public function setProducts($products)
  {
    $this->products = $products;
  }
  
  public function getProducts()
  {
    return $this->products;
  }
}


class_alias(GoogleCloudPaymentsResellerSubscriptionV1EntitleSubscriptionRequestLineItemEntitlementDetails::class, 'Google_Service_PaymentsResellerSubscription_GoogleCloudPaymentsResellerSubscriptionV1EntitleSubscriptionRequestLineItemEntitlementDetails');

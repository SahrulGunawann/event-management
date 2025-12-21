<?php


namespace Google\Service\PaymentsResellerSubscription;

class EntitleSubscriptionRequestLineItemEntitlementDetails extends \Google\Collection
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


class_alias(EntitleSubscriptionRequestLineItemEntitlementDetails::class, 'Google_Service_PaymentsResellerSubscription_EntitleSubscriptionRequestLineItemEntitlementDetails');

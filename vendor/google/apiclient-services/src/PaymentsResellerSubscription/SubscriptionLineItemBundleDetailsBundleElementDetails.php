<?php


namespace Google\Service\PaymentsResellerSubscription;

class SubscriptionLineItemBundleDetailsBundleElementDetails extends \Google\Model
{
  
  public $product;
  
  public $userAccountLinkedTime;

  
  public function setProduct($product)
  {
    $this->product = $product;
  }
  
  public function getProduct()
  {
    return $this->product;
  }
  
  public function setUserAccountLinkedTime($userAccountLinkedTime)
  {
    $this->userAccountLinkedTime = $userAccountLinkedTime;
  }
  
  public function getUserAccountLinkedTime()
  {
    return $this->userAccountLinkedTime;
  }
}


class_alias(SubscriptionLineItemBundleDetailsBundleElementDetails::class, 'Google_Service_PaymentsResellerSubscription_SubscriptionLineItemBundleDetailsBundleElementDetails');

<?php


namespace Google\Service\PaymentsResellerSubscription;

class ProductBundleDetailsBundleElement extends \Google\Model
{
  
  public $product;

  
  public function setProduct($product)
  {
    $this->product = $product;
  }
  
  public function getProduct()
  {
    return $this->product;
  }
}


class_alias(ProductBundleDetailsBundleElement::class, 'Google_Service_PaymentsResellerSubscription_ProductBundleDetailsBundleElement');

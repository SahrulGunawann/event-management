<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ProductDetail extends \Google\Model
{
  protected $productType = GoogleCloudRetailV2Product::class;
  protected $productDataType = '';
  
  public $quantity;

  
  public function setProduct(GoogleCloudRetailV2Product $product)
  {
    $this->product = $product;
  }
  
  public function getProduct()
  {
    return $this->product;
  }
  
  public function setQuantity($quantity)
  {
    $this->quantity = $quantity;
  }
  
  public function getQuantity()
  {
    return $this->quantity;
  }
}


class_alias(GoogleCloudRetailV2ProductDetail::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ProductDetail');

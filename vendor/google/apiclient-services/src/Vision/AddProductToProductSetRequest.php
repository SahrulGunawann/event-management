<?php


namespace Google\Service\Vision;

class AddProductToProductSetRequest extends \Google\Model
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


class_alias(AddProductToProductSetRequest::class, 'Google_Service_Vision_AddProductToProductSetRequest');
